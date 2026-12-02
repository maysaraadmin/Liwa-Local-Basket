<?php

namespace App\Contracts;

use App\Models\Order;
use App\Models\Producer;

interface NotificationChannel
{
    /**
     * Send the producer notification for the given order.
     *
     * @return array{status: string, error: ?string}
     */
    public function send(Order $order, Producer $producer): array;

    public function name(): string;
}
