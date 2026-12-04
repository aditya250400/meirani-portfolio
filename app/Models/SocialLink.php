<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class SocialLink extends Model
{
    protected $fillable = [
        'icon',
        'label',
        'url',
        'group',
        'sort_order',
        'is_active',
        'show_on_home',
        'show_on_footer',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'show_on_footer' => 'boolean',
        ];
    }

    public function scopeActive(Builder $q): void
    {
        $q->where('is_active', true)->orderBy('sort_order');
    }



    public static function guessIcon(?string $url): string
    {
        if (empty($url)) {
            return 'link';
        }

        $url = trim($url);
        $lowerUrl = strtolower($url);

        // Contact protocols
        if (str_starts_with($lowerUrl, 'mailto:')) {
            return 'email';
        }

        if (str_starts_with($lowerUrl, 'tel:')) {
            return 'phone';
        }

        if (str_starts_with($lowerUrl, 'sms:')) {
            return 'sms';
        }

        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');

        if (!$host) {
            return 'link';
        }

        $map = [
            // Social media
            'tiktok.com' => 'tiktok',
            'instagram.com' => 'instagram',
            'facebook.com' => 'facebook',
            'fb.com' => 'facebook',
            'x.com' => 'x',
            'twitter.com' => 'x',
            'threads.net' => 'threads',
            'snapchat.com' => 'snapchat',
            'pinterest.com' => 'pinterest',
            'pin.it' => 'pinterest',
            'reddit.com' => 'reddit',
            'tumblr.com' => 'tumblr',
            'bsky.app' => 'bluesky',
            'bluesky.app' => 'bluesky',
            'mastodon.social' => 'mastodon',

            // Video & streaming
            'youtube.com' => 'youtube',
            'youtu.be' => 'youtube',
            'twitch.tv' => 'twitch',
            'kick.com' => 'kick',
            'vimeo.com' => 'vimeo',

            // Music
            'spotify.com' => 'spotify',
            'soundcloud.com' => 'soundcloud',
            'music.apple.com' => 'apple_music',
            'bandcamp.com' => 'bandcamp',

            // Professional & creative
            'linkedin.com' => 'linkedin',
            'github.com' => 'github',
            'gitlab.com' => 'gitlab',
            'medium.com' => 'medium',
            'behance.net' => 'behance',
            'dribbble.com' => 'dribbble',
            'figma.com' => 'figma',
            'codepen.io' => 'codepen',
            'stackoverflow.com' => 'stackoverflow',

            // Messaging
            'wa.me' => 'whatsapp',
            'whatsapp.com' => 'whatsapp',
            'telegram.org' => 'telegram',
            't.me' => 'telegram',
            'telegram.me' => 'telegram',
            'discord.com' => 'discord',
            'discord.gg' => 'discord',
            'messenger.com' => 'messenger',
            'm.me' => 'messenger',
            'line.me' => 'line',
            'wechat.com' => 'wechat',
            'signal.org' => 'signal',
            'viber.com' => 'viber',
            'skype.com' => 'skype',

            // Personal links
            'linktr.ee' => 'linktree',
            'beacons.ai' => 'beacons',
            'substack.com' => 'substack',
            'blogger.com' => 'blog',
            'wordpress.com' => 'blog',
            'medium.com' => 'medium',
            'drive.google.com' => 'google_drive',
            'docs.google.com' => 'google_drive',
            'dropbox.com' => 'dropbox',
            'microsoft.com' => 'microsoft',
            'apple.com' => 'apple',
            'google.com' => 'google',

            // Marketplace
            'shopee.co.id' => 'shopee',
            'shopee.com' => 'shopee',
            'tokopedia.com' => 'tokopedia',
            'lazada.co.id' => 'lazada',
            'lazada.com' => 'lazada',
            'amazon.com' => 'amazon',
            'amazon.co.uk' => 'amazon',
            'etsy.com' => 'etsy',
            'shopify.com' => 'shopify',
            'collshp.com' => 'collshp',

            // Payment & support
            'saweria.co' => 'saweria',
            'paypal.com' => 'paypal',
            'paypal.me' => 'paypal',
            'stripe.com' => 'stripe',
            'patreon.com' => 'patreon',
            'ko-fi.com' => 'kofi',
            'buymeacoffee.com' => 'buymeacoffee',

            // Other services
            'capcut.com' => 'capcut',
            'capcutshare.com' => 'capcut',
            'maps.google.com' => 'maps',
            'maps.app.goo.gl' => 'maps',
            'calendar.google.com' => 'calendar',
        ];

        foreach ($map as $domain => $icon) {
            if (
                $host === $domain ||
                str_ends_with($host, '.' . $domain)
            ) {
                return $icon;
            }
        }

        return 'link';
    }



    // Tambahkan di dalam class SocialLink

    protected static function booted(): void
    {
        static::saving(function (SocialLink $socialLink) {
            if (! $socialLink->is_active) {
                return;
            }

            $query = static::query()
                ->where('is_active', true)
                ->when(
                    $socialLink->exists,
                    fn($query) => $query->where(
                        $socialLink->getKeyName(),
                        '!=',
                        $socialLink->getKey()
                    )
                );

            if ($socialLink->show_on_home) {
                $homeCount = (clone $query)
                    ->where('show_on_home', true)
                    ->count();

                if ($homeCount >= 6) {
                    throw ValidationException::withMessages([
                        'show_on_home' => 'Find Me sudah penuh! Maksimal hanya 6 link aktif. Nonaktifkan link lainnya terlebih dahulu.',
                    ]);
                }
            }

            if ($socialLink->show_on_footer) {
                $footerCount = (clone $query)
                    ->where('show_on_footer', true)
                    ->count();

                if ($footerCount >= 6) {
                    throw ValidationException::withMessages([
                        'show_on_footer' => 'Footer sudah penuh! Maksimal hanya 3 link aktif. Nonaktifkan link lainnya terlebih dahulu.',
                    ]);
                }
            }
        });
    }
}
