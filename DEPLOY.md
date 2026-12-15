# Deploy checklist — Zheng Marketplace

Use this on production (e.g. zhengkyc.com) after uploading code.

## 1. Environment

The current Composer lockfile requires **PHP 8.4.1 or newer**. Set the cPanel website runtime to PHP 8.4 (or newer) as well as using the same version in the GitHub Actions build.

Copy `.env.example` values you need, then set at least:

| Key | Notes |
|-----|--------|
| `APP_URL` | Public HTTPS URL (no trailing slash issues for mail/links) |
| `APP_ENV=production` | |
| `APP_DEBUG=false` | |
| `DB_*` | MySQL credentials |
| `MAIL_MAILER=smtp` | Do **not** leave `log` in production |
| `MAIL_HOST` / `MAIL_PORT` / `MAIL_USERNAME` / `MAIL_PASSWORD` | Real SMTP (e.g. Mailgun, SES, cPanel) |
| `MAIL_FROM_ADDRESS` / `MAIL_FROM_NAME` | Must be allowed by your SMTP provider |
| `MAIL_VERIFY_PEER` | Set to `false` on cPanel if login emails fail with a certificate hostname mismatch |
| `QUEUE_CONNECTION=database` | Required for blockchain verify jobs |
| `SESSION_DRIVER` / `CACHE_STORE` | Prefer `database` or `redis` |

Also upload/sync the entire `lang/` directory (missing locales show raw keys like `site.nav.home`).

In cPanel, set the `zhengkyc.com` document root to the app's `zhengkyc.com/public/` directory. Keep the Laravel app root (with `app/`, `vendor/`, and `.env`) one directory above that public document root. The workflow syncs these locations separately.

### cPanel email (certificate mismatch)

If login fails with `Peer certificate CN=*.web-hosting.com did not match expected CN=mail.yourdomain.com`, edit production `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=mail.zhengkyc.com
MAIL_PORT=587
MAIL_SCHEME=smtp
MAIL_USERNAME=your-email@zhengkyc.com
MAIL_PASSWORD=your-mailbox-password
MAIL_FROM_ADDRESS=your-email@zhengkyc.com
MAIL_FROM_NAME="Zheng Marketplace"
MAIL_VERIFY_PEER=false
```

Then run `php artisan config:clear` (or `config:cache`) on the server.

Alternatively use cPanel **Connect Devices** → SMTP settings exactly as shown (host/port/encryption).

## 2. Install & migrate

On each push to `main`, GitHub Actions can run migrations automatically after FTP deploy (see **Automated deploy** below).

Manual first-time / fallback commands on the server:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate   # only if APP_KEY empty
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Or run the bundled script from the app root:

```bash
bash scripts/post-deploy.sh
```

### Automated FTP deploy (GitHub Actions — no SSH)

The workflow in `.github/workflows/deploy.yml`:

1. Installs production Composer dependencies and builds frontend assets
2. FTP syncs Laravel application files, including `vendor/`, to `zhengkyc.com/`
3. FTP syncs only `public/` files to `zhengkyc.com/public/`; private app files and runtime storage are excluded from that sync
4. **HTTPS hook:** calls `POST /_deploy/run`, checks each Artisan exit code, applies pending migrations, then refreshes caches. A failed command makes the GitHub job fail.

This works on **FTP-only cPanel** — no SSH or Terminal required.

#### Fix `530 Login authentication failed`

Every failed run stopped at FTP login — GitHub secrets are wrong, missing, or the protocol does not match cPanel.

**Step 1 — Get exact values from cPanel**

1. Log in to **cPanel**
2. Go to **Files → FTP Accounts**
3. Click **Configure FTP Client** on your account
4. Copy **FTP Server**, **Username**, and reset the password if unsure

Typical values:

| Field | Example |
|-------|---------|
| FTP Server | `ftp.zhengkyc.com` or server hostname |
| Username | cPanel user (`zhenhlkl`) **or** full FTP login (`info@zhengkyc.com`) — use exactly what cPanel shows |
| Password | The FTP account password (not necessarily your cPanel login password) |

**Step 2 — Test in FileZilla first**

Connect with the same host, username, and password:

- Try **FTPS (explicit)** on port **21** first (workflow default)
- If that fails, try plain **FTP** on port **21**

If FileZilla cannot connect, fix credentials in cPanel first.

**Step 3 — Add GitHub secrets / variables**

Repo → **Settings → Secrets and variables → Actions**

Put the **hostname in a Variable** (not a secret) so GitHub can show it in logs if DNS fails:

**Variables**

| Variable | Value |
|----------|--------|
| `FTP_SERVER` | Hostname only, e.g. `ftp.zhengkyc.com` or `server172.web-hosting.com` |
| `FTP_APP_DIR` | Remote Laravel app directory, relative to the FTP login. Defaults to `../../zhengkyc.com/`. It must end in `zhengkyc.com`; the workflow puts public files in its `public/` child. The old `FTP_SERVER_DIR` variable is ignored. |
| `FTP_PROTOCOL` | Optional: `ftps` (default) or `ftp` if the host only supports plain FTP |
| `FTP_PORT` | Optional: `21` (default), or the port shown by cPanel |
| `FTP_SECURITY` | Optional: `loose` (default); use `strict` if the server certificate validates correctly |

**Secrets**

| Secret | Value |
|--------|--------|
| `FTP_USERNAME` | Exact username from cPanel |
| `FTP_PASSWORD` | Exact FTP password — re-type manually, no extra spaces |

Do **not** use `ftp://`, `ftps://`, a URL, or a trailing slash.

If you see `getaddrinfo ENOTFOUND`, DNS cannot resolve that hostname. For Namecheap, use cPanel → **Server Information → Server Name** as `serverNNN.web-hosting.com`.

**Step 4 — Protocol variable (if FTPS fails)**

Repo → **Settings → Secrets and variables → Actions → Variables**

| Variable | Value | When |
|----------|--------|------|
| `FTP_PROTOCOL` | `ftp` | If FileZilla only works with plain FTP |
| `FTP_PROTOCOL` | `ftps` | Default — encrypted FTP on port 21 |
| `FTP_PORT` | `21` | Usually 21 |

**Step 5 — Re-run**

Actions → **Deploy Laravel via FTP** → **Run workflow**

#### Required: automatic migrations after deploy

Add to production `.env`:

```env
DEPLOY_TOKEN=your-long-random-secret-here
```

GitHub secrets:

| Secret | Value |
|--------|--------|
| `DEPLOY_HOOK_URL` | `https://zhengkyc.com/_deploy/run` |
| `DEPLOY_TOKEN` | Same string as production `.env` |

Both secrets are required by the workflow. The hook checks command exit codes and returns a failure if migration or cache refresh fails. It only runs migrations and caches; it does not seed catalog data on each deploy.

**Security:** Wrong token → 403. No token in `.env` → 404.

### Run migrations separately

After the matching application code has been uploaded, open GitHub → **Actions** → **Migrate Production Database** → **Run workflow**. This manual workflow calls the same authenticated hook without running an FTP upload. It applies pending migrations and refreshes Laravel caches. Run `php artisan db:seed --force` separately only when you intentionally need the initial country and category catalog.

The deploy and migration workflows share a concurrency lock so they do not run against production at the same time.

## 3. Queue worker (required)

Blockchain auto-verify and some notifications need a worker:

```bash
php artisan queue:work --sleep=3 --tries=3
```

Keep it running via Supervisor, systemd, or your host’s “Laravel queue” tool.

## 4. Scheduler (required)

Add a cron entry (every minute):

```cron
* * * * * cd /path/to/zheng-marketplace && php artisan schedule:run >> /dev/null 2>&1
```

This runs `payments:verify-pending` and other scheduled tasks.

## 5. Admin settings after deploy

1. **USDT wallets** — enable at least one network and set deposit addresses (checkout returns 503 if none).
2. **Blockchain APIs** (optional) — TronGrid / Etherscan-style keys; leave auto-verify off until keys work.
3. **Solana** — needs a Solscan API key for auto-verify; otherwise confirm Solana payments manually.
4. **Site name / social share image** — Settings → Social Share.

## 6. Smoke test

- [ ] Home + language switcher
- [ ] Place a test USDT order (or use a small amount)
- [ ] Confirm payment in admin → buyer email + download link with `?token=`
- [ ] Guest download without token returns 403
- [ ] Login OTP email arrives
- [ ] `queue:work` processes jobs without errors
