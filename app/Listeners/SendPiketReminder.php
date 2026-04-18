<?php

namespace App\Listeners;

use App\Events\PiketReminderGenerated;
use App\Jobs\SendPiketReminderJob;

class SendPiketReminder
{
    public function handle(PiketReminderGenerated $event)
    {
        SendPiketReminderJob::dispatch(
            $event->peserta->id,
            $event->peserta->id_user
        )->onQueue('reminders');
    }
}
