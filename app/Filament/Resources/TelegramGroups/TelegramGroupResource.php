<?php

namespace App\Filament\Resources\TelegramGroups;

use App\Filament\Resources\TelegramGroups\Pages\CreateTelegramGroup;
use App\Filament\Resources\TelegramGroups\Pages\EditTelegramGroup;
use App\Filament\Resources\TelegramGroups\Pages\ListTelegramGroups;
use App\Filament\Resources\TelegramGroups\Schemas\TelegramGroupForm;
use App\Filament\Resources\TelegramGroups\Tables\TelegramGroupsTable;
use App\Models\TelegramGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TelegramGroupResource extends Resource
{
    protected static ?string $model = TelegramGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $modelLabel = 'Grup Telegram';

    protected static ?string $pluralModelLabel = 'Grup Telegram';

    protected static ?string $navigationLabel = 'Grup Telegram';

    public static function form(Schema $schema): Schema
    {
        return TelegramGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TelegramGroupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTelegramGroups::route('/'),
            'create' => CreateTelegramGroup::route('/create'),
            'edit' => EditTelegramGroup::route('/{record}/edit'),
        ];
    }
}
