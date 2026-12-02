<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentStatusNotification extends Notification
{
    use Queueable;

    protected $pembayaran;
    protected $status;
    protected $alasan;

    public function __construct($pembayaran, $status, $alasan = null)
    {
        $this->pembayaran = $pembayaran;
        $this->status = $status;
        $this->alasan = $alasan;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $diterima = $this->status === 'lunas';

        return [
            'judul' => $diterima
                ? 'Pembayaran Berhasil Diverifikasi'
                : 'Pembayaran Ditolak',

            'pesan' => $diterima
                ? 'Pembayaran kos periode ' . ($this->pembayaran->bulan ?? $this->pembayaran->periode) . ' telah diterima dan dinyatakan lunas.'
                : 'Bukti pembayaran periode ' . ($this->pembayaran->bulan ?? $this->pembayaran->periode) . ' ditolak. ' . ($this->alasan ?: 'Silakan unggah ulang bukti pembayaran.'),

            'pembayaran_id' => $this->pembayaran->id,
            'bulan' => $this->pembayaran->bulan ?? $this->pembayaran->periode,
            'jumlah' => $this->pembayaran->jumlah,
            'jenis' => $diterima ? 'pembayaran_diterima' : 'pembayaran_ditolak',
        ];
    }
}
