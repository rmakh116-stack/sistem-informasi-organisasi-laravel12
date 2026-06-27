<?php

namespace App\Services;

use App\Models\CashTransaction;
use App\Models\TipeKas;

class CashBalanceService
{
    /**
     * @return array{incomeTotal:int, expenseTotal:int, rawBalance:int, balance:int}
     */
    public function totals(?array $dateRange = null, ?int $exceptTransactionId = null): array
    {
        $masukIds = TipeKas::where('nama_tipe', 'Masuk')->pluck('id');
        $keluarIds = TipeKas::where('nama_tipe', 'Keluar')->pluck('id');

        $baseQuery = CashTransaction::query();

        if ($exceptTransactionId !== null) {
            $baseQuery->whereKeyNot($exceptTransactionId);
        }

        if ($dateRange !== null) {
            $baseQuery->whereBetween('tanggal', $dateRange);
        }

        $incomeTotal = (int) (clone $baseQuery)->whereIn('tipe_id', $masukIds)->sum('jumlah');
        $expenseTotal = (int) (clone $baseQuery)->whereIn('tipe_id', $keluarIds)->sum('jumlah');
        $rawBalance = $incomeTotal - $expenseTotal;

        return [
            'incomeTotal' => $incomeTotal,
            'expenseTotal' => $expenseTotal,
            'rawBalance' => $rawBalance,
            'balance' => max(0, $rawBalance),
        ];
    }

    public function rawBalance(?int $exceptTransactionId = null): int
    {
        return $this->totals(null, $exceptTransactionId)['rawBalance'];
    }
}
