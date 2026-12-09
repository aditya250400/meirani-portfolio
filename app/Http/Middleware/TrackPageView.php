<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use App\Support\TrafficStats;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Mencatat page view setelah response terkirim (terminate), jadi tidak memperlambat halaman.
 * Yang disimpan hanya hash anonim, path, dan tanggal. IP dan user agent tidak disimpan.
 */
class TrackPageView
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|telegram|preview|headless|lighthouse|pagespeed|gtmetrix|curl|wget|python-requests|go-http|httpclient|axios|node-fetch|monitor|uptime|pingdom|scrapy/i';

    private const SKIP_PATHS = ['cms', 'cms/*', 'livewire', 'livewire/*', 'filament/*', 'up', 'storage/*', 'build/*', 'api/*', '_debugbar/*'];

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            if ($this->shouldTrack($request, $response)) {
                $this->record($request);
            }
        } catch (Throwable $e) {
            report($e); // tracking tidak boleh merusak situs
        }
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200) {
            return false;
        }

        if ($request->expectsJson() || $request->is(...self::SKIP_PATHS)) {
            return false;
        }

        // Request asset (.js, .css, .svg, .jpg, dst.)
        if (pathinfo($request->path(), PATHINFO_EXTENSION) !== '') {
            return false;
        }

        // Prefetch dan partial reload Inertia bukan kunjungan baru
        if (
            $request->header('Purpose') === 'prefetch'
            || $request->header('Sec-Purpose') === 'prefetch'
            || $request->hasHeader('X-Inertia-Partial-Component')
        ) {
            return false;
        }

        $ua = (string) $request->userAgent();

        return $ua !== '' && ! preg_match(self::BOT_PATTERN, $ua);
    }

    private function record(Request $request): void
    {
        $today = Carbon::now(TrafficStats::TZ)->toDateString();
        $salt = hash_hmac('sha256', $today, (string) config('app.key'));   // salt berganti tiap hari

        PageView::create([
            'visitor_hash' => hash_hmac('sha256', $request->ip() . '|' . $request->userAgent(), $salt),
            'path' => Str::limit('/' . ltrim($request->path(), '/'), 255, ''),
            'visited_on' => $today,
        ]);
    }
}
