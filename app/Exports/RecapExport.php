<?php

namespace App\Exports;

use App\Support\RecapCalculator;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RecapExport implements WithMultipleSheets
{
    public function __construct(
        private readonly int $userId,
        private readonly string $periodType,
        private readonly string $anchorDate,
    ) {}

    /**
     * @return array<int, object>
     */
    public function sheets(): array
    {
        $summary = RecapCalculator::summarize($this->userId, $this->periodType, $this->anchorDate);

        return [
            new RecapGroupSheet($summary['per_group']),
            new RecapKeywordSheet($summary['per_keyword']),
        ];
    }
}
