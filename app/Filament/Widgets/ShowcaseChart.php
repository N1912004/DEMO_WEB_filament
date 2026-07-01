<?php

namespace App\Filament\Widgets;

use App\Models\ShowcaseItem;
use Filament\Widgets\ChartWidget;

class ShowcaseChart extends ChartWidget
{
    protected static ?string $heading = 'Ngân sách theo Danh mục';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        // Query category budgets
        $data = ShowcaseItem::selectRaw('category, SUM(budget) as total_budget')
            ->groupBy('category')
            ->get();

        $labels = $data->pluck('category')->map(fn($cat) => match($cat) {
            'Technology' => 'Công nghệ',
            'Design' => 'Thiết kế',
            'Marketing' => 'Tiếp thị',
            default => $cat,
        })->toArray();

        $values = $data->pluck('total_budget')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Ngân sách (VND)',
                    'data' => $values,
                    'backgroundColor' => [
                        'rgba(245, 158, 11, 0.6)', // Amber
                        'rgba(59, 130, 246, 0.6)', // Blue
                        'rgba(16, 185, 129, 0.6)', // Emerald
                    ],
                    'borderColor' => [
                        'rgb(245, 158, 11)',
                        'rgb(59, 130, 246)',
                        'rgb(16, 185, 129)',
                    ],
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
