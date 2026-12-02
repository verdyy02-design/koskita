<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewReviewNotification extends Notification
{
    use Queueable;

    protected $ulasan;

    public function __construct($ulasan)
    {
        $this->ulasan = $ulasan;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $this->ulasan->loadMissing('user');

        $nama = $this->ulasan->user->name ?? 'Pengguna';

        return [
            'judul' => 'Ulasan Baru Masuk dan menunggu persetujuan',
            'pesan' => "$nama mengirimkan ulasan baru dengan rating {$this->ulasan->rating}/5.",
            'ulasan_id' => $this->ulasan->id,
            'jenis' => 'ulasan_baru',
        ];
    }
}
