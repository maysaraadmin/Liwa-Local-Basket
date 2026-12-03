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

    /**
     * Send a campaign message directly to a customer phone number.
     *
     * @return array{status: string, error: ?string}
     */
    public function sendToCustomer(Order $order, string $phone, string $message): array;

    public function name(): string;
}
