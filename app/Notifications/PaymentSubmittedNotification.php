<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentSubmittedNotification extends Notification
{
    use Queueable;

    protected $pembayaran;

    public function __construct($pembayaran)
    {
        $this->pembayaran = $pembayaran;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $this->pembayaran->loadMissing('penghuni.user', 'penghuni.kamar');

        $penghuni = $this->pembayaran->penghuni;
        $nama = $penghuni->user->name ?? 'Penghuni';
        $kamar = $penghuni->kamar->nomor_kamar ?? '-';

        return [
            'judul' => 'Pembayaran Baru Masuk',
            'pesan' => "$nama dari kamar $kamar mengirim bukti pembayaran.",
            'pembayaran_id' => $this->pembayaran->id,
            'bulan' => $this->pembayaran->bulan,
            'jumlah' => $this->pembayaran->jumlah,
            'jenis' => 'pembayaran_masuk',
        ];
    }
}