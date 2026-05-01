<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PemenangDiumumkanNotification extends Notification
{
    use Queueable;
    protected $tahun;
    public function __construct($tahun) { $this->tahun = $tahun; }
    public function via($notifiable) { return ['database']; }
    public function toArray($notifiable) {
        return [
            'title'   => '🏆 Hasil Final Ditetapkan!',
            'message' => "Pemenang Mitra Teladan periode {$this->tahun} telah disahkan. Silakan cek laporan akhir.",
            'url'     => route('ketua-tim.dashboard'),
            'icon'    => 'trophy',
            'type'    => 'success'
        ];
    }
}