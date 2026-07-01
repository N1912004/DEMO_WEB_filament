<?php

namespace App\Filament\Widgets;

use App\Models\ShowcaseItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ShowcaseStats extends BaseWidget
{
    // Make sure the widget only refreshes when needed
    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        $totalItems = ShowcaseItem::count();
        $totalBudget = ShowcaseItem::sum('budget');
        $approvedCount = ShowcaseItem::where('is_approved', true)->count();
        $approvalRate = $totalItems > 0 ? round(($approvedCount / $totalItems) * 100) : 0;

        return [
            Stat::make('Tổng Bản ghi Showcase', $totalItems)
                ->description('Tổng số bản ghi demo trong database')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 3, 5, 2, 8, 6, 9])
                ->color('success'),

            Stat::make('Tổng Ngân sách Dự kiến', number_format($totalBudget, 0, ',', '.') . ' VND')
                ->description('Tổng hợp ngân sách tất cả các mục')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),

            Stat::make('Tỷ lệ Phê duyệt', $approvalRate . '%')
                ->description('Tỷ lệ bản ghi đã được phê duyệt')
                ->descriptionIcon('heroicon-m-check-badge')
                ->chart([1, 2, 4, 3, 5, 8, 9])
                ->color($approvalRate > 70 ? 'success' : 'warning'),
        ];
    }
}
