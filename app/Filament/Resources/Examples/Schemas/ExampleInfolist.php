<?php

namespace App\Filament\Resources\Examples\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ExampleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id'),
                TextEntry::make('hidden'),
                TextEntry::make('name'),
            ]);
    }
}
