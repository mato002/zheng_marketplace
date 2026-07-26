# Deploy checklist — Zheng Marketplace

Use this on production (e.g. zhengkyc.com) after uploading code.

## 1. Environment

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

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate   # only if APP_KEY empty
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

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
