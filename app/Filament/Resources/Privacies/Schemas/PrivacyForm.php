<?php

namespace App\Filament\Resources\Privacies\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PrivacyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes')
                    ->columnSpanFull()
                    ->description('Insira o texto da política de privacidade.')
                    ->schema([
                        RichEditor::make('content')
                            ->label('Política de Privacidade')
                            ->required(),
                    ])
                    ->columns(1),
            ]);
    }
}
