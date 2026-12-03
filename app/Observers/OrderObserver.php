<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;

class OrderObserver
{
    public function created(Order $order): void
    {
        Cache::forget('dashboard_stats');
    }

    public function updated(Order $order): void
    {
        Cache::forget('dashboard_stats');
    }

    public function deleted(Order $order): void
    {
        Cache::forget('dashboard_stats');
    }
}
