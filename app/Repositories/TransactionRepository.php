<?php

namespace App\Repositories;

use App\Models\Transaction;

class TransactionRepository
{
    public function create(array $data): void
    {
        Transaction::create($data);
    }

    public function getUserTransactions(int $userId, array $filters)
    {
        return Transaction::with(['sender', 'receiver'])
            ->where(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                    ->orWhere('receiver_id', $userId);
            })
            ->when($filters['type'] ?? null, function ($query, $type) {
                $query->where('type', $type);
            })
           ->when($filters['start_date'] ?? null, function ($query, $date) {
                $query->whereRaw('DATE(created_at) >= ?', [$date]);
            })
            ->when($filters['end_date'] ?? null, function ($query, $date) {
                $query->whereRaw('DATE(created_at) <= ?', [$date]);
            })
            ->latest()
            ->paginate(10);
    }
}