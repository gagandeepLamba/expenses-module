<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Modules\Expenses\Models\Expense;

class ExpenseCreatedNotification extends Notification
{
    use Queueable;

    public Expense $expense;

    public function __construct(Expense $expense)
    {
        $this->expense = $expense;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'id' => $this->expense->id,
            'title' => $this->expense->title,
            'amount' => (float) $this->expense->amount,
            'expense_date' => $this->expense->expense_date->toDateString(),
        ];
    }
}
