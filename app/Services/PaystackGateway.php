<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class PaystackGateway
{
    public function enabled(): bool
    {
        return filled(config('services.paystack.secret_key'))
            && \App\Models\Setting::bool('paystack_payments_enabled', true);
    }

    public function currency(): string
    {
        return strtoupper((string) config('services.paystack.currency', 'USD'));
    }

    public function newReference(): string
    {
        return 'ZM-'.Str::upper(Str::random(24));
    }

    public function initialize(string $email, int $amountSubunits, string $currency, string $reference, string $callbackUrl, array $metadata = []): array
    {
        $data = $this->client()->post('/transaction/initialize', [
            'email' => $email,
            'amount' => $amountSubunits,
            'currency' => $currency,
            'reference' => $reference,
            'callback_url' => $callbackUrl,
            'metadata' => $metadata,
        ])->throw()->json();

        if (! ($data['status'] ?? false) || ! filled(data_get($data, 'data.authorization_url'))) {
            throw new RuntimeException((string) ($data['message'] ?? 'Paystack did not return a checkout URL.'));
        }

        return $data['data'];
    }

    public function verify(string $reference): array
    {
        $data = $this->client()->get('/transaction/verify/'.rawurlencode($reference))->throw()->json();

        if (! ($data['status'] ?? false) || ! is_array($data['data'] ?? null)) {
            throw new RuntimeException((string) ($data['message'] ?? 'Paystack verification failed.'));
        }

        return $data['data'];
    }

    public function validWebhookSignature(string $rawBody, ?string $modernHeader, ?string $legacyHeader): bool
    {
        $webhookSecret = (string) config('services.paystack.webhook_secret');
        $secretKey = (string) config('services.paystack.secret_key');

        if ($modernHeader && $webhookSecret !== '') {
            $timestamp = null;
            $signatures = [];
            foreach (explode(',', $modernHeader) as $entry) {
                [$key, $value] = array_pad(explode('=', trim($entry), 2), 2, null);
                if ($key === 't') {
                    if ($timestamp !== null || ! is_string($value) || ! ctype_digit($value)) {
                        return false;
                    }
                    $timestamp = (int) $value;
                } elseif ($key === 'v1' && is_string($value) && preg_match('/^[a-f0-9]{128}$/i', $value)) {
                    $signatures[] = strtolower($value);
                }
            }

            if ($timestamp === null || abs(now()->timestamp - $timestamp) > 300 || $signatures === []) {
                return false;
            }

            $expected = hash_hmac('sha512', $timestamp.'.'.$rawBody, $webhookSecret);
            foreach ($signatures as $signature) {
                if (hash_equals($expected, $signature)) {
                    return true;
                }
            }
        }

        if ($legacyHeader && $secretKey !== '' && preg_match('/^[a-f0-9]{128}$/i', $legacyHeader)) {
            return hash_equals(hash_hmac('sha512', $rawBody, $secretKey), strtolower($legacyHeader));
        }

        return false;
    }

    private function client(): PendingRequest
    {
        $secret = (string) config('services.paystack.secret_key');
        if ($secret === '') {
            throw new RuntimeException('Paystack is not configured. Add PAYSTACK_SECRET_KEY to the server environment.');
        }

        return Http::baseUrl(rtrim((string) config('services.paystack.base_url'), '/'))
            ->withToken($secret)
            ->acceptJson()
            ->asJson()
            ->timeout(25);
    }
}
