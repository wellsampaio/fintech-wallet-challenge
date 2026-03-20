<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Repositories\WalletRepository;
use App\Repositories\TransactionRepository;
use Illuminate\Support\Facades\DB;
use Exception;

class TransferService
{
    public function __construct(
        private UserRepository $userRepository,
        private WalletRepository $walletRepository,
        private TransactionRepository $transactionRepository
    ) {}

    public function execute(User $sender, string $receiverEmail, float $amount)
    {
        $receiver = $this->userRepository->findByEmail($receiverEmail);

        if ($sender->id === $receiver->id) {
            throw new Exception('Não pode transferir para si mesmo');
        }

        DB::transaction(function () use ($sender, $receiver, $amount) {

            $senderWallet = $this->walletRepository->findByUserIdForUpdate($sender->id);
            $receiverWallet = $this->walletRepository->findByUserIdForUpdate($receiver->id);

            if ($senderWallet->balance < $amount) {
                throw new Exception('Saldo insuficiente');
            }

            // Débito
            $this->walletRepository->decrement($senderWallet, $amount);

            // Crédito
            $this->walletRepository->increment($receiverWallet, $amount);

            // Transações
            $this->transactionRepository->create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
                'amount' => $amount,
                'type' => 'debit'
            ]);

            $this->transactionRepository->create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
                'amount' => $amount,
                'type' => 'credit'
            ]);
        });
    }
}