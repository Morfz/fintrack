<?php

namespace App\Observers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Storage;

class TransactionObserver
{
    public function deleted(Transaction $transaction): void
    {
        if ($transaction->receipt_path) {
            Storage::disk('private')->delete($transaction->receipt_path);
        }
    }
}
