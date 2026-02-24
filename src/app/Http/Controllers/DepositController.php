<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BalanceService;
use Illuminate\Http\JsonResponse;

class DepositController extends Controller
{
    protected BalanceService $balanceService;

    public function __construct(BalanceService $balanceService)
    {
        $this->balanceService = $balanceService;
    }

    public function deposit(Request $request): JsonResponse
    {
        $request->validate([
            'user' => 'required|integer|exists:crypto_users,id',
            'amount' => 'required|numeric|min:0.00000001',
            'currency' => 'required|string|max:10',
            'order' => 'nullable|integer|exists:crypto_orders,id',
        ]);

        $userId = (int) $request->input('user');
        $amount = (float) $request->input('amount');
        $currency = $request->input('currency');
        $orderId = $request->input('order') ? (int) $request->input('order') : null;

        try {
            $transaction = $this->balanceService->deposit($userId, $amount, $currency, $orderId);

            return response()->json([
                'success' => true,
                'transaction_id' => $transaction->id,
                'balance' => $transaction->balance->balance,
                'status' => $transaction->status,
                'tx_hash' => $transaction->tx_hash,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
