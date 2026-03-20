<?php
namespace App\Repositories;

use App\Models\Wallet;

class WalletRepository
{
    public function findByUserIdForUpdate(int $userId): Wallet
    {
        return Wallet::where('user_id', $userId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function decrement(Wallet $wallet, float $amount): void
    {
        $wallet->decrement('balance', $amount);
    }

    public function increment(Wallet $wallet, float $amount): void
    {
        $wallet->increment('balance', $amount);
    }
}