<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Budget;

class NewBudgetCreated extends Notification
{
    use Queueable;

    protected Budget $budget;

    public function __construct(Budget $budget)
    {
        $this->budget = $budget;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'budget_id' => $this->budget->id,
            'title' => $this->budget->budget_title,
            'amount_khr' => $this->budget->budget_amount_khr,
            'amount_usd' => $this->budget->budget_amount_usd,
            'created_by' => $this->budget->created_by,
            'message' => "A new budget '{$this->budget->budget_title}' was created.",
            'created_at' => $this->budget->created_at,
        ];
    }

    public function toArray($notifiable)
    {
        return $this->toDatabase($notifiable);
    }
}
