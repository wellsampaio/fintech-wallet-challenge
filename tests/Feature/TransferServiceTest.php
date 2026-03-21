<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransferServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_successfully()
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        Wallet::create([
            'user_id' => $sender->id,
            'balance' => 100
        ]);

        Wallet::create([
            'user_id' => $receiver->id,
            'balance' => 0
        ]);

        $this->actingAs($sender);

        $response = $this->postJson('/api/transfer', [
            'email' => $receiver->email,
            'amount' => 50
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('wallets', [
            'user_id' => $sender->id,
            'balance' => 50
        ]);

        $this->assertDatabaseHas('wallets', [
            'user_id' => $receiver->id,
            'balance' => 50
        ]);

        $this->assertDatabaseCount('transactions', 2);
    }

    public function test_cannot_transfer_to_self()
    {
        $user = User::factory()->create();

        Wallet::create([
            'user_id' => $user->id,
            'balance' => 100
        ]);

        $this->actingAs($user);

        $response = $this->postJson('/api/transfer', [
            'email' => $user->email,
            'amount' => 50
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'Não pode transferir para si mesmo'
            ]);

        $this->assertDatabaseHas('wallets', [
            'user_id' => $user->id,
            'balance' => 100
        ]);

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_cannot_transfer_with_insufficient_balance()
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        Wallet::create([
            'user_id' => $sender->id,
            'balance' => 10 
        ]);

        Wallet::create([
            'user_id' => $receiver->id,
            'balance' => 0
        ]);

        $this->actingAs($sender);

        $response = $this->postJson('/api/transfer', [
            'email' => $receiver->email,
            'amount' => 50
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'Saldo insuficiente'
            ]);

        $this->assertDatabaseHas('wallets', [
            'user_id' => $sender->id,
            'balance' => 10
        ]);

        $this->assertDatabaseHas('wallets', [
            'user_id' => $receiver->id,
            'balance' => 0
        ]);

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_transfer_creates_debit_and_credit_transactions()
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        Wallet::create([
            'user_id' => $sender->id,
            'balance' => 100
        ]);

        Wallet::create([
            'user_id' => $receiver->id,
            'balance' => 0
        ]);

        // Autenticar
        $this->actingAs($sender);

        $this->postJson('/api/transfer', [
            'email' => $receiver->email,
            'amount' => 30
        ])->assertStatus(200);


        $this->assertDatabaseHas('transactions', [
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'amount' => 30,
            'type' => 'debit'
        ]);

        $this->assertDatabaseHas('transactions', [
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'amount' => 30,
            'type' => 'credit'
        ]);

        $this->assertDatabaseCount('transactions', 2);
    }

    
}