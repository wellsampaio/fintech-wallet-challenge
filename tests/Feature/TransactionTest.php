<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_transactions_with_filters_and_pagination()
    {
        $user = User::factory()->create();

        $otherUser = User::factory()->create();

        Transaction::factory()->count(15)->create([
            'sender_id' => $user->id,
            'receiver_id' => $otherUser->id,
            'type' => 'debit',
        ]);

        Transaction::factory()->count(5)->create([
            'sender_id' => $otherUser->id,
            'receiver_id' => $user->id,
            'type' => 'credit',
        ]);

        $this->actingAs($user);

        $response = $this->getJson('/api/transactions?type=debit&page=1');

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'current_page',
            'data',
            'last_page',
            'per_page',
            'total'
        ]);

        foreach ($response->json('data') as $transaction) {
            $this->assertEquals('debit', $transaction['type']);
        }

        $this->assertCount(10, $response->json('data'));
    }
}