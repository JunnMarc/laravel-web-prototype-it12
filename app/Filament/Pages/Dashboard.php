<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets;

class Dashboard extends BaseDashboard
{
    /**
     * Order in navigation.
     */
    protected static ?int $navigationSort = -2;

    /**
     * Override the widgets shown on dashboard.
     */
    public function getWidgets(): array
    {
        return [
            // Built-in widgets
            Widgets\AccountWidget::class,
            Widgets\FilamentInfoWidget::class,
            \App\Filament\Widgets\ClockWidget::class
        ];
    }

    /**
     * Override how many columns the widget grid has.
     */
    public function getColumns(): int | array
    {
        return 2;
    }
}
