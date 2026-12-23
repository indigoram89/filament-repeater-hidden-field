<?php

namespace App\Filament\Resources\Examples\Schemas;

use Filament\Forms\Components\Hidden;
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
                        Hidden::make('hidden')
                            ->default('value'),

                        TextInput::make('name')
                            ->required(),
                    ]),
            ]);
    }
}
