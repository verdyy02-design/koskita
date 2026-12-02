<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TechnicianAssignedNotification extends Notification
{
    use Queueable;

    protected $keluhan;

    public function __construct($keluhan)
    {
        $this->keluhan = $keluhan;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $this->keluhan->loadMissing('penghuni.user', 'kamar');

        $namaPenghuni = $this->keluhan->penghuni->user->name ?? 'Penghuni';
        $nomorKamar = $this->keluhan->kamar->nomor_kamar ?? '-';

        return [
            'judul' => 'Penugasan Keluhan Baru',
            'pesan' => "Kamu mendapat tugas menangani keluhan dari {$namaPenghuni}, kamar {$nomorKamar}: {$this->keluhan->judul}.",
            'keluhan_id' => $this->keluhan->id,
            'jenis' => 'penugasan_keluhan',
        ];
    }
}
