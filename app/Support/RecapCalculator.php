<?php

namespace App\Support;

use App\Models\Capture;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class RecapCalculator
{
    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    public static function dateRange(string $periodType, string $anchorDate): array
    {
        $anchor = Carbon::parse($anchorDate);

        return $periodType === 'month'
            ? [$anchor->copy()->startOfMonth(), $anchor->copy()->endOfMonth()]
            : [$anchor->copy()->startOfWeek(), $anchor->copy()->endOfWeek()];
    }

    public static function periodLabel(string $periodType, string $anchorDate): string
    {
        [$start, $end] = self::dateRange($periodType, $anchorDate);

        return $periodType === 'month'
            ? $start->translatedFormat('F Y')
            : $start->translatedFormat('d M').' - '.$end->translatedFormat('d M Y');
    }

    /**
     * @return array{start: Carbon, end: Carbon, total: int, per_group: Collection<array-key, int<0, max>>, per_keyword: Collection<array-key, int>}
     */
    public static function summarize(int $userId, string $periodType, string $anchorDate): array
    {
        [$start, $end] = self::dateRange($periodType, $anchorDate);

        $captures = Capture::query()
            ->where('user_id', $userId)
            ->whereBetween('captured_at', [$start, $end])
            ->with('telegramGroup')
            ->get();

        $perGroup = $captures
            ->groupBy(fn (Capture $c) => $c->telegramGroup->title ?? 'Tidak diketahui')
            ->map->count()
            ->sortDesc();

        $perKeyword = $captures
            ->flatMap(fn (Capture $c) => $c->matched_keywords ?? [])
            ->countBy()
            ->sortDesc();

        return [
            'start' => $start,
            'end' => $end,
            'total' => $captures->count(),
            'per_group' => $perGroup,
            'per_keyword' => $perKeyword,
        ];
    }
}
