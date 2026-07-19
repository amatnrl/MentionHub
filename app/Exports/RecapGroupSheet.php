<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RecapGroupSheet implements FromCollection, WithHeadings, WithTitle
{
    /**
     * @param  Collection<array-key, int<0, max>>  $perGroup
     */
    public function __construct(private readonly Collection $perGroup) {}

    public function collection(): Collection
    {
        return $this->perGroup
            ->map(fn (int $count, int|string $group) => ['grup' => $group, 'jumlah' => $count])
            ->values();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return ['Grup', 'Jumlah Tangkapan'];
    }

    public function title(): string
    {
        return 'Per Grup';
    }
}
