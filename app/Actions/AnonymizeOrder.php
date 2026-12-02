<?php

namespace App\Actions;

use App\Models\Order;

class AnonymizeOrder
{
    public function execute(Order $order): Order
    {
        $order->update([
            'customer_name' => '[anonymized]',
            'customer_phone' => '[anonymized]',
            'anonymized_at' => now(),
        ]);

        return $order->refresh();
    }
}
