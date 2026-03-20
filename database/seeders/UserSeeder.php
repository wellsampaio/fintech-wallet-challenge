<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

        public function run(): void
    {
        // 👤 Remetente
        $sender = User::create([
            'name' => 'Usuário 1',
            'email' => 'usuario1@teste.com',
            'password' => Hash::make('123456')
        ]);

        Wallet::create([
            'user_id' => $sender->id,
            'balance' => 1000.00
        ]);

        // 👤 Destinatário
        $receiver = User::create([
            'name' => 'usuario2',
            'email' => 'usuario2@teste.com',
            'password' => Hash::make('123456')
        ]);

        Wallet::create([
            'user_id' => $receiver->id,
            'balance' => 1000.00
        ]);
    }
}
