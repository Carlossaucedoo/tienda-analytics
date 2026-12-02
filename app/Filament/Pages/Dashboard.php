<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $title = 'Analíticas de la tienda';

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Select::make('dias')
                            ->label('Periodo')
                            ->options([
                                7 => 'Últimos 7 días',
                                30 => 'Últimos 30 días',
                                90 => 'Últimos 90 días',
                            ])
                            ->default(30)
                            ->selectablePlaceholder(false),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
