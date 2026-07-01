<?php

namespace App\Filament\Widgets;

use App\Models\ShowcaseItem;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class ShowcaseTableWidget extends BaseWidget
{
    protected static ?string $heading = 'Top Bản ghi Ngân sách cao nhất';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ShowcaseItem::query()->orderBy('budget', 'desc')->limit(3)
            )
            ->columns([
                Tables\Columns\ImageColumn::make('avatar_url')
                    ->label('Ảnh đại diện')
                    ->circular()
                    ->defaultImageUrl(fn () => 'https://ui-avatars.com/api/?name=Avatar'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Họ tên')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('category')
                    ->label('Danh mục')
                    ->badge(),
                Tables\Columns\TextColumn::make('budget')
                    ->label('Ngân sách')
                    ->money('VND', locale: 'vi')
                    ->color('success'),
            ])
            ->paginated(false);
    }
}
