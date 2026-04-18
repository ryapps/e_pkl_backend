<?php

namespace App\Listeners;

use App\Events\PresentasiReminderGenerated;
use App\Jobs\SendPresentasiReminderJob;

class SendPresentasiReminder
{
    public function handle(PresentasiReminderGenerated $event)
    {
        SendPresentasiReminderJob::dispatch(
            $event->peserta->id,
            $event->peserta->id_user
        )->onQueue('reminders');
    }
}
