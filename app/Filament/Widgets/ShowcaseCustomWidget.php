<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class ShowcaseCustomWidget extends Widget
{
    protected static string $view = 'filament.widgets.showcase-custom-widget';

    // Specify size or span
    protected int | string | array $columnSpan = 1;
}
