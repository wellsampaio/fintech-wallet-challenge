<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransferRequest;
use App\Services\TransferService;
use Illuminate\Http\JsonResponse;

class TransferController extends Controller
{
    public function __construct(
        private TransferService $transferService
    ) {}

    public function transfer(TransferRequest $request): JsonResponse
    {
        try {
            $this->transferService->execute(
                auth()->user(),
                $request->email,
                $request->amount
            );

            return response()->json([
                'message' => 'Transferência realizada com sucesso'
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }
}