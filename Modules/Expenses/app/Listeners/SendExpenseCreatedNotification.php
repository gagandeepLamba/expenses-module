<?php

namespace App\Listeners;

use Modules\Expenses\Events\ExpenseCreated;
use Modules\Expenses\Notifications\ExpenseCreatedNotification;
use Illuminate\Support\Facades\Notification;

class SendExpenseCreatedNotification
{
    public function handle(ExpenseCreated $event): void
    {
        // Send to "system" user via database notification (no real user in assessment)
    //    Notification::route('database', 'system')->notify(new ExpenseCreatedNotification($event->expense));
    }
}

