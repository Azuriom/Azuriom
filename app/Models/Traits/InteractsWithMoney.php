<?php

namespace Azuriom\Models\Traits;

use UnderflowException;

trait InteractsWithMoney
{
    /**
     * Manage the site money balance of a model.
     *
     * @mixin \Illuminate\Database\Eloquent\Model
     */
    public function addMoney(float $amount): void
    {
        $this->increment('money', $amount);
    }

    /**
     * Remove the given amount from the balance.
     *
     * The balance is checked and debited in a single query, so concurrent
     * calls can't make it negative.
     *
     * @throws \UnderflowException If the balance is lower than the amount.
     */
    public function removeMoney(float $amount): void
    {
        if ($amount === 0.0) {
            return;
        }

        // Ensure balance can never be negative.
        $updated = static::whereKey($this->getKey())
            ->where('money', '>=', $amount)
            ->decrement('money', $amount);

        if ($updated === 0) {
            throw new UnderflowException('Insufficient balance');
        }

        $this->money = static::whereKey($this->getKey())->value('money');
        $this->syncChanges();
        $this->fireModelEvent('updated', false);
        $this->syncOriginalAttribute('money');
    }

    /**
     * Determine if the current user balance covers the given amount.
     */
    public function hasMoney(float $amount): bool
    {
        return $this->money >= $amount;
    }
}
