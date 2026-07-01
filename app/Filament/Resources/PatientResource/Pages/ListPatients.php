<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListPatients extends ListRecords
{
    protected static string $resource = PatientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [
            'all' => Tab::make(__('patient.tab_all'))
                ->icon('heroicon-o-users')
                ->badge(fn () => static::getResource()::getModel()::count())
                ->modifyQueryUsing(fn (Builder $query) => $query->withoutTrashed()),
        ];

        if (auth()->user()?->can('restore_any_patient')) {
            $tabs['trashed'] = Tab::make(__('patient.tab_trashed'))
                ->icon('heroicon-o-trash')
                ->badge(fn () => static::getResource()::getModel()::onlyTrashed()->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->onlyTrashed());
        }

        return $tabs;
    }
}
