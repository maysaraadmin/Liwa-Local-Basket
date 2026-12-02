<?php

namespace App\Models\Concerns;

trait HasOrderStateMachine
{
    public const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'ready' => 'Ready',
        'fulfilled' => 'Fulfilled',
        'cancelled' => 'Cancelled',
    ];

    public const TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['ready', 'cancelled'],
        'ready' => ['fulfilled', 'cancelled'],
        'fulfilled' => [],
        'cancelled' => [],
    ];

    public function canTransitionTo(string $newStatus): bool
    {
        $currentStatus = $this->status;

        if (! isset(self::TRANSITIONS[$currentStatus])) {
            return false;
        }

        return in_array($newStatus, self::TRANSITIONS[$currentStatus], true);
    }

    public function transitionTo(string $newStatus): bool
    {
        if (! $this->canTransitionTo($newStatus)) {
            return false;
        }

        $this->status = $newStatus;
        $this->save();

        return true;
    }

    public function getValidTransitions(): array
    {
        $currentStatus = $this->status;

        return self::TRANSITIONS[$currentStatus] ?? [];
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isReady(): bool
    {
        return $this->status === 'ready';
    }

    public function isFulfilled(): bool
    {
        return $this->status === 'fulfilled';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['pending', 'confirmed', 'ready'], true);
    }
}
