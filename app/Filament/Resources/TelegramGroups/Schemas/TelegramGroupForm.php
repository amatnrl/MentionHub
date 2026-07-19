<?php

namespace App\Filament\Resources\TelegramGroups\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TelegramGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('chat_id')
                    ->label('ID Chat Telegram')
                    ->required()
                    ->numeric(),
                TextInput::make('title')
                    ->label('Nama Grup')
                    ->required(),
                TextInput::make('username')
                    ->label('Username Grup')
                    ->prefix('@'),
                Select::make('type')
                    ->label('Tipe')
                    ->options([
                        'group' => 'Grup',
                        'supergroup' => 'Supergrup',
                        'channel' => 'Channel',
                    ])
                    ->required(),
                Toggle::make('is_active')
                    ->label('Aktif Dipantau')
                    ->default(true),
            ]);
    }
}
