<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class RecapKeywordSheet implements FromCollection, WithHeadings, WithTitle
{
    /**
     * @param  Collection<array-key, int>  $perKeyword
     */
    public function __construct(private readonly Collection $perKeyword) {}

    public function collection(): Collection
    {
        return $this->perKeyword
            ->map(fn (int $count, int|string $term) => ['kata_kunci' => $term, 'jumlah' => $count])
            ->values();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return ['Kata Kunci', 'Jumlah Tangkapan'];
    }

    public function title(): string
    {
        return 'Per Kata Kunci';
    }
}
