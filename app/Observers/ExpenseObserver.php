<?php

namespace App\Observers;

use App\Models\Expense;
use App\Models\CashTransaction;

class ExpenseObserver
{
    /**
     * Handle the Expense "created" event.
     */
    public function created(Expense $expense)
    {
        // تسجيل حركة نقدية خروج
        CashTransaction::create([
            'type' => 'out',
            'amount' => $expense->amount,
            'source' => "مصروف: {$expense->title}"
        ]);
    }
}
