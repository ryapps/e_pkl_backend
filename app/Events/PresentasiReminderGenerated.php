<?php

namespace App\Events;

use App\Models\Peserta;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PresentasiReminderGenerated
{
    use Dispatchable, SerializesModels;

    public $peserta;

    public function __construct(Peserta $peserta)
    {
        $this->peserta = $peserta;
    }
}
