<?php

namespace App\Filament\Resources\Examples\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExampleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Repeater::make('items')
                    ->minItems(1)
                    ->schema([
                        TextInput::make('hidden')
                            ->default('value')
                            ->hidden(),

                        TextInput::make('name')
                            ->required(),
                    ]),
            ]);
    }
}
