<?php

namespace App\Support;

use App\Models\PageView;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class TrafficStats
{
    public const TZ = 'Asia/Jakarta';

    public static function today(): Carbon
    {
        return Carbon::now(self::TZ)->startOfDay();
    }

    /** Pengunjung unik hari ini (hash berbeda). */
    public static function visitorsToday(): int
    {
        return PageView::where('visited_on', self::today()->toDateString())
            ->distinct()->count('visitor_hash');
    }

    /** Total page views dalam N hari terakhir, termasuk hari ini. */
    public static function pageViews(int $days): int
    {
        return PageView::where('visited_on', '>=', self::today()->subDays($days - 1)->toDateString())->count();
    }

    /**
     * Data per hari untuk N hari terakhir (hari tanpa kunjungan diisi 0).
     *
     * @return Collection<int, array{date:string,label:string,views:int,visitors:int}>
     */
    public static function daily(int $days): Collection
    {
        $start = self::today()->subDays($days - 1);
        $rows = self::rowsSince($start);

        return collect(range(0, $days - 1))->map(function ($i) use ($start, $rows) {
            $day = $start->copy()->addDays($i);
            $key = $day->toDateString();

            return [
                'date' => $key,
                'label' => $day->translatedFormat('d M'),
                'views' => $rows[$key]['views'] ?? 0,
                'visitors' => $rows[$key]['visitors'] ?? 0,
            ];
        });
    }

    /**
     * Data per bulan untuk N bulan terakhir. Pengunjung = jumlah pengunjung unik harian
     * (satu orang yang datang di dua hari berbeda terhitung dua kali).
     *
     * @return Collection<int, array{label:string,views:int,visitors:int}>
     */
    public static function monthly(int $months = 12): Collection
    {
        $start = self::today()->startOfMonth()->subMonths($months - 1);
        $rows = self::rowsSince($start);

        return collect(range(0, $months - 1))->map(function ($i) use ($start, $rows) {
            $month = $start->copy()->addMonths($i);
            $prefix = $month->format('Y-m');
            $inMonth = $rows->filter(fn ($r, $date) => str_starts_with($date, $prefix));

            return [
                'label' => $month->translatedFormat('M Y'),
                'views' => $inMonth->sum('views'),
                'visitors' => $inMonth->sum('visitors'),
            ];
        });
    }

    /** @return Collection<string, array{views:int,visitors:int}> dengan key Y-m-d */
    private static function rowsSince(Carbon $start): Collection
    {
        return PageView::query()
            ->where('visited_on', '>=', $start->toDateString())
            ->selectRaw('visited_on, count(*) as views, count(distinct visitor_hash) as visitors')
            ->groupBy('visited_on')
            ->get()
            ->mapWithKeys(fn ($r) => [
                Carbon::parse($r->visited_on)->toDateString() => [
                    'views' => (int) $r->views,
                    'visitors' => (int) $r->visitors,
                ],
            ]);
    }
}
