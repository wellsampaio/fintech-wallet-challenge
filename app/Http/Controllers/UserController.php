<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'id' => $request->user()->id,
            'name' => $request->user()->name,
            'email' => $request->user()->email,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout realizado com sucesso']);
    }

    public function dashboard(): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        $wallet = $user->wallet;

        $transactions = Transaction::with('receiver')
        ->where('sender_id', $user->id)
        ->where('type', 'debit')
        ->latest()
        ->take(5)
        ->get();

        return response()->json([
            'balance' => $wallet->balance,
            'transactions' => $transactions
        ]);
    }

    public function transactions(Request $request): JsonResponse
    {
        $user = auth()->user();

        $transactions = app(\App\Repositories\TransactionRepository::class)
            ->getUserTransactions($user->id, $request->all());

        return response()->json($transactions);
    }
}
