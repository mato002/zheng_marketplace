<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuyRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'country_id',
        'title',
        'featured_image',
        'domain',
        'budget',
        'quantity',
        'description',
        'status',
    ];

    /**
     * Brand domain for logo lookup: stored value, or inferred from the title.
     */
    public function resolvedDomain(): ?string
    {
        if (filled($this->domain)) {
            return ltrim($this->domain, '/');
        }

        $haystack = strtolower(($this->title ?? '').' '.($this->description ?? ''));

        $map = [
            'okx' => 'okx.com',
            'binance' => 'binance.com',
            'bybit' => 'bybit.com',
            'coinbase' => 'coinbase.com',
            'kraken' => 'kraken.com',
            'kucoin' => 'kucoin.com',
            'bitget' => 'bitget.com',
            'gate.io' => 'gate.io',
            'gateio' => 'gate.io',
            'huobi' => 'htx.com',
            'htx' => 'htx.com',
            'mexc' => 'mexc.com',
            'crypto.com' => 'crypto.com',
            'gemini' => 'gemini.com',
            'bitstamp' => 'bitstamp.net',
            'paypal' => 'paypal.com',
            'wise' => 'wise.com',
            'revolut' => 'revolut.com',
            'chase' => 'chase.com',
            'telegram' => 'telegram.org',
            'whatsapp' => 'whatsapp.com',
            'instagram' => 'instagram.com',
            'facebook' => 'facebook.com',
            'twitter' => 'x.com',
            'tiktok' => 'tiktok.com',
            'discord' => 'discord.com',
            'linkedin' => 'linkedin.com',
            'youtube' => 'youtube.com',
            'gmail' => 'gmail.com',
            'google' => 'google.com',
            'apple' => 'apple.com',
            'microsoft' => 'microsoft.com',
            'amazon' => 'amazon.com',
            'ebay' => 'ebay.com',
            'etsy' => 'etsy.com',
            'uber' => 'uber.com',
            'airbnb' => 'airbnb.com',
            'netflix' => 'netflix.com',
            'spotify' => 'spotify.com',
            'steam' => 'steampowered.com',
            'twitch' => 'twitch.tv',
            'reddit' => 'reddit.com',
            'snapchat' => 'snapchat.com',
            'wechat' => 'wechat.com',
            'alipay' => 'alipay.com',
            'venmo' => 'venmo.com',
            'cash app' => 'cash.app',
            'zelle' => 'zellepay.com',
            'stripe' => 'stripe.com',
            'shopify' => 'shopify.com',
            'onlyfans' => 'onlyfans.com',
            'paxful' => 'paxful.com',
            'bitfinex' => 'bitfinex.com',
            'bitmex' => 'bitmex.com',
            'deribit' => 'deribit.com',
            'upwork' => 'upwork.com',
            'fiverr' => 'fiverr.com',
        ];

        foreach ($map as $keyword => $domain) {
            if (str_contains($haystack, $keyword)) {
                return $domain;
            }
        }

        // Standalone "X" as Twitter (e.g. "Telegram + X")
        if (preg_match('/(?:^|[\s+&,])x(?:[\s+&,.]|$)/i', $this->title ?? '')) {
            return 'x.com';
        }

        return null;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
