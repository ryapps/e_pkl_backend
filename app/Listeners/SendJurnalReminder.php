<?php

namespace App\Listeners;

use App\Events\JurnalReminderGenerated;
use App\Jobs\SendJurnalReminderJob;

class SendJurnalReminder
{
    public function handle(JurnalReminderGenerated $event)
    {
        dispatch(new SendJurnalReminderJob(
            $event->peserta->id,
            $event->peserta->id_user
        ));
    }
}
