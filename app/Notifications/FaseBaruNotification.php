<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FaseBaruNotification extends Notification
{
    use Queueable;
    protected $tahun;
    public function __construct($tahun) { $this->tahun = $tahun; }
    public function via($notifiable) { return ['database']; }
    public function toArray($notifiable) {
        return [
            'title'   => '📅 Jadwal AMS Diperbarui!',
            'message' => "Admin telah membuka fase penilaian untuk periode {$this->tahun}. Silakan cek dashboard Anda.",
            'url'     => route('ketua-tim.dashboard'),
            'icon'    => 'calendar',
            'type'    => 'info'
        ];
    }
}