<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BalanceService;
use Exception;

class WithdrawController extends Controller
{
    protected $balanceService;

    public function __construct(BalanceService $balanceService)
    {
        $this->balanceService = $balanceService;
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'user' => 'required|integer',
            'order' => 'required|integer',
            'amount' => 'required',
            'currency' => 'required|string|max:10',
        ]);

        $userId = (int) $request->input('user');
        $orderId = (int) $request->input('order');
        $amount = (float) str_replace(',', '.', $request->input('amount')); // <- здесь
        $currency = $request->input('currency');

        try {
            $transaction = $this->balanceService->withdraw($userId, $orderId, $amount, $currency);

            return response()->json([
                'success' => true,
                'transaction_id' => $transaction->id,
                'amount' => $transaction->amount,
                'currency' => $currency,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
