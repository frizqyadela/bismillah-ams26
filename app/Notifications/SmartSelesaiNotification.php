<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SmartSelesaiNotification extends Notification
{
    use Queueable;
    protected $tahun;
    public function __construct($tahun) { $this->tahun = $tahun; }
    public function via($notifiable) { return ['database']; }
    public function toArray($notifiable) {
        return [
            'title'   => '📊 Perhitungan SMART Selesai!',
            'message' => "Admin telah menyelesaikan perhitungan SMART periode {$this->tahun}. Hasil ranking siap ditinjau.",
            'url'     => route('ketua-tim.dashboard'),
            'icon'    => 'chart-bar',
            'type'    => 'info'
        ];
    }
}