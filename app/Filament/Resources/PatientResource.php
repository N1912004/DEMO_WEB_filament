<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PatientResource\Pages;
use App\Filament\Resources\PatientResource\RelationManagers;
use App\Models\Patient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PatientResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = Patient::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function getNavigationLabel(): string
    {
        return __('patient.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('patient.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('patient.plural_model_label');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('patient.navigation_group');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('patient.section_personal'))
                    ->description(__('patient.section_personal_desc'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('patient.name'))
                            ->required()
                            ->maxLength(255)
                            ->placeholder(__('patient.name_placeholder')),
                        Forms\Components\TextInput::make('phone')
                            ->label(__('patient.phone'))
                            ->required()
                            ->tel()
                            ->maxLength(50)
                            ->placeholder(__('patient.phone_placeholder')),
                        Forms\Components\TextInput::make('email')
                            ->label(__('patient.email'))
                            ->email()
                            ->maxLength(255)
                            ->placeholder(__('patient.email_placeholder')),
                        Forms\Components\DatePicker::make('date_of_birth')
                            ->label(__('patient.date_of_birth'))
                            ->maxDate(now()),
                        Forms\Components\Select::make('gender')
                            ->label(__('patient.gender'))
                            ->options([
                                'male' => __('patient.gender_male'),
                                'female' => __('patient.gender_female'),
                                'other' => __('patient.gender_other'),
                            ])
                            ->default('other')
                            ->required(),
                        Forms\Components\TextInput::make('address')
                            ->label(__('patient.address'))
                            ->maxLength(500)
                            ->placeholder(__('patient.address_placeholder'))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make(__('patient.section_medical'))
                    ->description(__('patient.section_medical_desc'))
                    ->schema([
                        Forms\Components\Textarea::make('medical_history')
                            ->label(__('patient.medical_history'))
                            ->rows(3)
                            ->placeholder(__('patient.medical_history_placeholder')),
                        Forms\Components\Textarea::make('notes')
                            ->label(__('patient.notes'))
                            ->rows(3)
                            ->placeholder(__('patient.notes_placeholder')),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('patient.name'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label(__('patient.phone'))
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('gender')
                    ->label(__('patient.gender'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'male' => 'success',
                        'female' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'male' => __('patient.gender_male'),
                        'female' => __('patient.gender_female'),
                        default => __('patient.gender_other'),
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('date_of_birth')
                    ->label(__('patient.date_of_birth'))
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('patient.created_at'))
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('gender')
                    ->label(__('patient.gender'))
                    ->options([
                        'male' => __('patient.gender_male'),
                        'female' => __('patient.gender_female'),
                        'other' => __('patient.gender_other'),
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn ($livewire) => $livewire->activeTab !== 'trashed'),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn ($livewire) => $livewire->activeTab !== 'trashed'),
                Tables\Actions\RestoreAction::make()
                    ->visible(fn ($livewire) => $livewire->activeTab === 'trashed'),
                Tables\Actions\ForceDeleteAction::make()
                    ->visible(fn ($livewire) => $livewire->activeTab === 'trashed'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn ($livewire) => $livewire->activeTab !== 'trashed'),
                    Tables\Actions\RestoreBulkAction::make()
                        ->visible(fn ($livewire) => $livewire->activeTab === 'trashed'),
                    Tables\Actions\ForceDeleteBulkAction::make()
                        ->visible(fn ($livewire) => $livewire->activeTab === 'trashed'),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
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
            'index' => Pages\ListPatients::route('/'),
            'create' => Pages\CreatePatient::route('/create'),
            'edit' => Pages\EditPatient::route('/{record}/edit'),
        ];
    }
}
