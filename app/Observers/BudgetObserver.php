<?php

namespace App\Observers;

use App\Models\Budget;
use App\Models\User;
use App\Notifications\NewBudgetCreated;
use Illuminate\Support\Facades\Notification;

class BudgetObserver
{
    /**
     * Handle the Budget "created" event.
     */
    public function created(Budget $budget): void
    {
        $users = User::all();
        if ($users->isNotEmpty()) {
            Notification::send($users, new NewBudgetCreated($budget));
        }
    }
}
