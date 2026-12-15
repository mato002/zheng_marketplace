<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Blockchain\BlockchainVerifier;
use App\Support\ContactChannels;
use App\Support\UsdtNetworks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name' => Setting::get('site_name', 'Zheng Marketplace'),
            'site_logo' => Setting::get('site_logo'),
            'site_favicon' => Setting::get('site_favicon'),
            'seo_description' => Setting::get('seo_description', 'Global Crypto Verification & Digital Services Marketplace'),
            'seo_keywords' => Setting::get('seo_keywords', 'crypto services, kyc verification, exchange accounts'),
            'seo_og_image' => Setting::get('seo_og_image'),
            'contact_email' => Setting::get('contact_email', 'contact@zhengkyc.com'),
            'telegram_url' => Setting::get('telegram_url', 'https://t.me/ZhengMarketplace'),
            'whatsapp_url' => Setting::get('whatsapp_url', 'https://wa.me/1234567890'),
            'telegram_bot_token' => Setting::get('telegram_bot_token', ''),
            'telegram_chat_id' => Setting::get('telegram_chat_id', ''),
            'footer_text' => Setting::get('footer_text', 'Your trusted partner for verified digital identities.'),
            'usdt_payments_enabled' => Setting::get('usdt_payments_enabled', '1'),
            'paystack_payments_enabled' => Setting::get('paystack_payments_enabled', '1'),
            'marketplace_commission_percent' => Setting::get('marketplace_commission_percent', '0'),
        ];

        foreach (UsdtNetworks::all() as $network) {
            $settings[$network['setting_key']] = Setting::get($network['setting_key'], '');
        }

        foreach (config('blockchain.providers', []) as $providerKey => $provider) {
            $settings[$provider['setting_key']] = Setting::get($provider['setting_key'], '');
        }

        $settings['blockchain_auto_verify_enabled'] = Setting::get('blockchain_auto_verify_enabled', '0');

        $usdtNetworks = UsdtNetworks::all();
        $blockchainProviders = config('blockchain.providers', []);
        $blockchainReadiness = app(BlockchainVerifier::class)->networkReadiness();
        $blockchainSummary = app(BlockchainVerifier::class)->integrationSummary();
        $contactChannels = old('contact_channels', ContactChannels::configured());
        $contactPlatforms = ContactChannels::PLATFORMS;
        $logoUrl = Setting::logoUrl();
        $faviconUrl = Setting::faviconUrl();
        $ogImageUrl = Setting::assetUrl('seo_og_image');

        return view('admin.settings.index', compact(
            'settings',
            'usdtNetworks',
            'blockchainProviders',
            'blockchainReadiness',
            'blockchainSummary',
            'contactChannels',
            'contactPlatforms',
            'logoUrl',
            'faviconUrl',
            'ogImageUrl'
        ));
    }

    public function store(Request $request)
    {
        $rules = [
            'site_name' => 'nullable|string|max:255',
            'site_logo' => 'nullable|file|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'site_favicon' => 'nullable|file|mimes:ico,png,jpg,jpeg,gif,webp|max:512',
            'seo_og_image' => 'nullable|file|mimes:jpeg,jpg,png,gif,webp|max:4096',
            'remove_site_logo' => 'nullable|boolean',
            'remove_site_favicon' => 'nullable|boolean',
            'remove_seo_og_image' => 'nullable|boolean',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:500',
            'contact_email' => 'nullable|email|max:255',
            'contact_channels' => 'nullable|array|max:12',
            'contact_channels.*.platform' => 'required|string|in:'.implode(',', array_keys(ContactChannels::PLATFORMS)),
            'contact_channels.*.label' => 'nullable|string|max:50',
            'contact_channels.*.value' => 'nullable|string|max:255',
            'contact_channels.*.enabled' => 'nullable|boolean',
            'telegram_bot_token' => 'nullable|string|max:255',
            'telegram_chat_id' => 'nullable|string|max:255',
            'footer_text' => 'nullable|string|max:500',
            'usdt_payments_enabled' => 'nullable|boolean',
            'paystack_payments_enabled' => 'nullable|boolean',
            'marketplace_commission_percent' => 'required|numeric|min:0|max:50',
            'blockchain_auto_verify_enabled' => 'nullable|boolean',
        ];

        foreach (UsdtNetworks::all() as $network) {
            $rules[$network['setting_key']] = 'nullable|string|max:255';
        }

        foreach (config('blockchain.providers', []) as $provider) {
            $rules[$provider['setting_key']] = 'nullable|string|max:255';
        }

        $validated = $request->validate($rules);

        unset($validated['site_logo'], $validated['site_favicon'], $validated['seo_og_image'], $validated['remove_site_logo'], $validated['remove_site_favicon'], $validated['remove_seo_og_image']);

        $validated['usdt_payments_enabled'] = $request->boolean('usdt_payments_enabled') ? '1' : '0';
        $validated['paystack_payments_enabled'] = $request->boolean('paystack_payments_enabled') ? '1' : '0';
        $validated['marketplace_commission_percent'] = number_format((float) $request->input('marketplace_commission_percent'), 2, '.', '');
        $validated['blockchain_auto_verify_enabled'] = $request->boolean('blockchain_auto_verify_enabled') ? '1' : '0';
        $channels = ContactChannels::normalize($request->input('contact_channels', []));
        $validated['contact_channels'] = json_encode($channels, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        // Keep legacy integrations working while storefront views migrate to dynamic channels.
        $enabledChannels = collect($channels)->where('enabled', true);
        $validated['telegram_url'] = data_get($enabledChannels->firstWhere('platform', 'telegram'), 'url', '');
        $validated['whatsapp_url'] = data_get($enabledChannels->firstWhere('platform', 'whatsapp'), 'url', '');

        foreach (UsdtNetworks::all() as $network) {
            $key = $network['setting_key'];
            $validated[$key] = trim((string) ($request->input($key) ?? ''));
        }

        foreach (config('blockchain.providers', []) as $provider) {
            $key = $provider['setting_key'];
            $validated[$key] = trim((string) ($request->input($key) ?? ''));
        }

        foreach ($validated as $key => $value) {
            Setting::set($key, $value ?? '');
        }

        $this->syncBrandingUpload($request, 'site_logo', 'settings/logo', $request->boolean('remove_site_logo'));
        $this->syncBrandingUpload($request, 'site_favicon', 'settings/favicon', $request->boolean('remove_site_favicon'));
        $this->syncBrandingUpload($request, 'seo_og_image', 'settings/og', $request->boolean('remove_seo_og_image'));

        return back()->with('success', 'Settings updated successfully.');
    }

    private function syncBrandingUpload(Request $request, string $key, string $directory, bool $remove = false): void
    {
        $current = Setting::get($key);

        if ($remove && $current) {
            if (! str_starts_with($current, 'http://') && ! str_starts_with($current, 'https://')) {
                Storage::disk('public')->delete($current);
            }
            Setting::set($key, '');

            return;
        }

        if (! $request->hasFile($key)) {
            return;
        }

        $path = $request->file($key)->store($directory, 'public');

        if (! $path || ! Storage::disk('public')->exists($path)) {
            throw ValidationException::withMessages([
                $key => 'The file could not be saved. Check the storage directory permissions and try again.',
            ]);
        }

        if ($current && ! str_starts_with($current, 'http://') && ! str_starts_with($current, 'https://')) {
            Storage::disk('public')->delete($current);
        }

        Setting::set($key, $path);
    }
}
