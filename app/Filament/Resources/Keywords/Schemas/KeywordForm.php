<?php

namespace App\Filament\Resources\Keywords\Schemas;

use App\Models\Keyword;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class KeywordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Pengguna')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),
                TextInput::make('term')
                    ->label('Kata Kunci / Username')
                    ->required(),
                Select::make('match_type')
                    ->label('Tipe Pencocokan')
                    ->options([
                        Keyword::MATCH_CONTAINS => 'Mengandung',
                        Keyword::MATCH_WORD => 'Kata Utuh',
                        Keyword::MATCH_EXACT => 'Persis Sama',
                    ])
                    ->default(Keyword::MATCH_CONTAINS)
                    ->required(),
                Toggle::make('is_mention')
                    ->label('Deteksi Tag Username (@mention)'),
                Select::make('context_before')
                    ->label('Jumlah Pesan Konteks Sebelumnya')
                    ->helperText('Ambil berapa pesan sebelum pesan yang mengandung kata ini?')
                    ->options(array_combine(range(0, 10), array_map(strval(...), range(0, 10))))
                    ->default(3)
                    ->required(),
                Toggle::make('case_sensitive')
                    ->label('Peka Huruf Besar/Kecil'),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
