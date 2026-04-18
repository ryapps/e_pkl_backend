<?php

namespace App\Helpers;

use App\Http\Resources\AcceptanceNotificationResource;
use App\Http\Resources\RejectionNotificationResource;
use App\Mail\InternshipAcceptedEmail;
use App\Mail\InternshipRejectedEmail;
use Mail;

class SendNotificationHelper
{
    public static function sendAcceptanceNotification($user, $magang, $pdfPath)
    {
        $internshipData = new AcceptanceNotificationResource($magang);

        Mail::to($user->email)->send(new InternshipAcceptedEmail($user, $internshipData, $pdfPath));
    }

    public static function sendRejectionNotification($user, $magang)
    {
        $internshipData = new RejectionNotificationResource($magang);

        $rejectionReason = 'Setelah melalui proses seleksi yang ketat, kami memutuskan untuk memilih kandidat lain yang lebih sesuai dengan kebutuhan posisi saat ini.';

        Mail::to($user->email)->send(new InternshipRejectedEmail($user, $internshipData, $rejectionReason));
    }
}