<?php

namespace App\Console\Commands;

use App\Models\Peserta;
use Illuminate\Console\Command;

class GenerateReminders extends Command
{
    protected $signature = 'reminder:generate';
    protected $description = 'Generate notifikasi otomatis (jurnal, piket, presentasi)';

    public function handle()
    {
        Peserta::chunk(100, function ($pesertaList) {
            foreach ($pesertaList as $peserta) {
                event(new \App\Events\JurnalReminderGenerated($peserta));
                event(new \App\Events\PresentasiReminderGenerated($peserta));
                event(new \App\Events\PiketReminderGenerated($peserta));
            }
        });


        $this->info('Reminder events sudah di-dispatch ke queue.');
    }
}
