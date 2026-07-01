<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuItemResource\Pages;
use App\Models\MenuItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MenuItemResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = MenuItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';
    protected static ?string $navigationLabel = 'Cấu hình Menu';
    protected static ?string $navigationGroup = 'Demo Components';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Thông tin Nhãn & Liên kết')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('label_vi')
                                    ->label('Nhãn tiếng Việt')
                                    ->required()
                                    ->placeholder('Ví dụ: Quản lý bệnh nhân'),

                                Forms\Components\TextInput::make('label_en')
                                    ->label('Nhãn tiếng Anh')
                                    ->required()
                                    ->placeholder('Ví dụ: Patients Management'),

                                Forms\Components\TextInput::make('url')
                                    ->label('Đường dẫn (URL / Route)')
                                    ->required()
                                    ->placeholder('Ví dụ: /admin/patients hoặc https://google.com')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Forms\Components\Section::make('Hiển thị & Phân quyền')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('icon')
                                    ->label('Icon (Heroicon)')
                                    ->placeholder('Ví dụ: heroicon-o-users')
                                    ->default('heroicon-o-link'),

                                Forms\Components\TextInput::make('group')
                                    ->label('Nhóm menu (Group)')
                                    ->placeholder('Ví dụ: Clinic Management'),

                                Forms\Components\TextInput::make('sort')
                                    ->label('Thứ tự sắp xếp')
                                    ->numeric()
                                    ->default(0),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('permission')
                                    ->label('Quyền truy cập yêu cầu')
                                    ->options([
                                        'view_any_patient' => 'Quyền xem bệnh nhân (view_any_patient)',
                                        'view_any_role' => 'Quyền quản trị viên (view_any_role)',
                                    ])
                                    ->placeholder('Không giới hạn (Công khai)')
                                    ->nullable()
                                    ->native(false),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Trạng thái hoạt động')
                                    ->default(true)
                                    ->inline(false)
                                    ->onColor('success')
                                    ->offColor('danger'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label_vi')
                    ->label('Nhãn tiếng Việt')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('label_en')
                    ->label('Nhãn tiếng Anh')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('url')
                    ->label('Đường dẫn')
                    ->searchable(),

                Tables\Columns\TextColumn::make('icon')
                    ->label('Icon')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Hoạt động')
                    ->onColor('success')
                    ->offColor('danger'),

                Tables\Columns\TextColumn::make('permission')
                    ->label('Quyền')
                    ->badge()
                    ->color('warning')
                    ->placeholder('Công khai'),

                Tables\Columns\TextColumn::make('sort')
                    ->label('Sắp xếp')
                    ->sortable(),
            ])
            ->defaultSort('sort', 'asc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Trạng thái hoạt động')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListMenuItems::route('/'),
            'create' => Pages\CreateMenuItem::route('/create'),
            'edit' => Pages\EditMenuItem::route('/{record}/edit'),
        ];
    }
}
