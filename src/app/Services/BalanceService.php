<?php

namespace App\Services;

use App\Models\CryptoBalance;
use App\Models\CryptoTransaction;
use App\Models\CryptoOrder;
use App\Models\CryptoUser;
use App\Models\CryptoLog;
use Illuminate\Support\Facades\DB;
use Exception;

class BalanceService
{
    /**
     * Списание средств с баланса пользователя
     *
     * @param int $userId
     * @param int|null $orderId
     * @param float $amount
     * @param string $currency
     * @return CryptoTransaction
     * @throws Exception
     */
    public function withdraw(int $userId, ?int $orderId, float $amount, string $currency): CryptoTransaction
    {
        return DB::transaction(function () use ($userId, $orderId, $amount, $currency) {

            // Находим баланс пользователя для указанной валюты
            $balance = CryptoBalance::where('user_id', $userId)
                ->where('currency', $currency)
                ->lockForUpdate() // блокируем строку на время транзакции
                ->firstOrFail();

            // Проверка достаточности средств с учётом frozen_balance
            $available = bcsub($balance->balance, $balance->frozen_balance, 12);
            if (bccomp($available, (string)$amount, 12) < 0) {
                throw new Exception("Недостаточно средств для списания: доступно {$available} {$currency}");
            }

            // Замораживаем средства
            $balance->frozen_balance = bcadd($balance->frozen_balance, (string)$amount, 12);
            $balance->save();

            $order = CryptoOrder::create([
                'user_id' => $userId,
                'balance_id' => $balance->id,
                'type' => 'withdraw',
                'amount' => $amount,
                'status' => 'pending',
            ]);

            // Создаём транзакцию
            $transaction = CryptoTransaction::create([
                'balance_id' => $balance->id,
                'type' => 'withdraw',
                'amount' => $amount,
                'status' => 'pending',
                'tx_hash' => null,
                'order_id' => $orderId,
            ]);

            // Создаём лог события
            CryptoLog::create([
                'user_id' => $userId,
                'event' => 'withdraw_initiated',
                'payload' => json_encode([
                    'transaction_id' => $transaction->id,
                    'amount' => $amount,
                    'currency' => $currency,
                    'order_id' => $orderId,
                ]),
            ]);

            return $transaction;
        });
    }

    /**
     * Зачисление средств на баланс пользователя
     *
     * @param int $userId
     * @param float $amount
     * @param string $currency
     * @param string|null $txHash
     * @return CryptoTransaction
     * @throws Exception
     */
    public function deposit(int $userId, float $amount, string $currency, ?string $txHash = null): CryptoTransaction
    {
        return DB::transaction(function () use ($userId, $amount, $currency, $txHash) {

            // Находим или создаём баланс пользователя
            $balance = CryptoBalance::firstOrCreate(
                ['user_id' => $userId, 'currency' => $currency],
                ['balance' => 0, 'frozen_balance' => 0]
            );

            // Добавляем средства
            $balance->balance = bcadd($balance->balance, (string)$amount, 12);
            $balance->save();

            // Создаём заказ для депозита
            $order = CryptoOrder::create([
                'user_id'    => $userId,
                'balance_id' => $balance->id,      // обязательное поле
                'type'       => 'deposit',         // теперь корректный type
                'amount'     => $amount,
                'status'     => 'pending',
            ]);

            // Создаём транзакцию, привязанную к заказу
            $transaction = CryptoTransaction::create([
                'balance_id' => $balance->id,
                'type'       => 'deposit',         // тип транзакции deposit
                'amount'     => $amount,
                'status'     => 'confirmed',       // депозиты сразу подтверждены
                'tx_hash'    => $txHash,
                'order_id'   => $order->id,
            ]);

            // Логируем событие
            CryptoLog::create([
                'user_id' => $userId,
                'event'   => 'deposit_completed',
                'payload' => json_encode([
                    'transaction_id' => $transaction->id,
                    'amount'         => $amount,
                    'currency'       => $currency,
                    'tx_hash'        => $txHash,
                    'order_id'       => $order->id,
                ]),
            ]);

            return $transaction;
        });
    }

    /**
     * Подтверждение завершения списания
     *
     * @param CryptoTransaction $transaction
     * @return CryptoTransaction
     */
    public function confirmWithdraw(CryptoTransaction $transaction): CryptoTransaction
    {
        return DB::transaction(function () use ($transaction) {
            $balance = CryptoBalance::lockForUpdate()->findOrFail($transaction->balance_id);

            // Снимаем замороженные средства
            $balance->frozen_balance = bcsub($balance->frozen_balance, (string)$transaction->amount, 12);
            $balance->balance = bcsub($balance->balance, (string)$transaction->amount, 12);
            $balance->save();

            $transaction->status = 'confirmed';
            $transaction->save();

            // Логируем подтверждение
            CryptoLog::create([
                'user_id' => $balance->user_id,
                'event' => 'withdraw_confirmed',
                'payload' => json_encode([
                    'transaction_id' => $transaction->id,
                    'amount' => $transaction->amount,
                    'currency' => $balance->currency,
                ]),
            ]);

            return $transaction;
        });
    }
}
