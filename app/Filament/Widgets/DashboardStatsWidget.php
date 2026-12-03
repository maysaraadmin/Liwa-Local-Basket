<?php

namespace App\Filament\Widgets;

use App\Models\NotificationLog;
use App\Models\Order;
use App\Models\Producer;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class DashboardStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return Cache::remember('dashboard_stats', 60, function () {
            return [
                Stat::make('Orders today', Order::whereDate('created_at', today())->count()),
                Stat::make('Pending orders', Order::where('status', Order::STATUS_PENDING)->count()),
                Stat::make('Total AED value', 'AED '.number_format((float) Order::sum('total_aed'), 2)),
                Stat::make('Active producers', Producer::where('is_active', true)->count()),
                Stat::make('Failed notifications', NotificationLog::where('status', NotificationLog::STATUS_FAILED)->count()),
            ];
        });
    }
}
