<?php

namespace App\Jobs;

use App\Interfaces\NotifikasiInterface;
use App\Interfaces\ReminderInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPiketReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $connection = 'database';
    public $queue = 'reminders';

    protected $pesertaId;
    protected $userId;

    public function __construct($pesertaId, $userId)
    {
        $this->pesertaId = $pesertaId;
        $this->userId    = $userId;
    }

    public function handle(ReminderInterface $reminder, NotifikasiInterface $notifikasi)
    {
        $jadwals = $reminder->getPiket($this->pesertaId);

        foreach ($jadwals as $jadwal) {
            $notifikasi->create([
                'id_user' => $this->userId,
                'pesan'   => "Piket {$jadwal['hari']} shift {$jadwal['shift']} di {$jadwal['lokasi']}",
                'status'  => 'unread'
            ]);
        }
    }
}
