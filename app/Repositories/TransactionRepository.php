<?php

namespace App\Repositories;

use App\Models\Transaction;

class TransactionRepository
{
    public function create(array $data): void
    {
        Transaction::create($data);
    }
}