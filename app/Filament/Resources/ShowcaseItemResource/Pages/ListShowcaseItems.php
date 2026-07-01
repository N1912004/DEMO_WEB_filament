<?php

namespace App\Filament\Resources\ShowcaseItemResource\Pages;

use App\Filament\Resources\ShowcaseItemResource;
use App\Filament\Widgets\ShowcaseStats;
use App\Filament\Widgets\ShowcaseChart;
use App\Filament\Widgets\ShowcaseCustomWidget;
use App\Filament\Widgets\ShowcaseTableWidget;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListShowcaseItems extends ListRecords
{
    protected static string $resource = ShowcaseItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            ShowcaseStats::class,
            ShowcaseCustomWidget::class,
            ShowcaseChart::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            ShowcaseTableWidget::class,
        ];
    }
}
