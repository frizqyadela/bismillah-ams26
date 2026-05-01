<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AhpInvalidNotification extends Notification
{
    use Queueable;
    protected $tahun;
    
    public function __construct($tahun) { $this->tahun = $tahun; }
    
    public function via($notifiable) { return ['database']; }
    
    public function toArray($notifiable) {
        return [
            'title'   => '⚠️ Perhitungan AHP Tidak Konsisten!',
            'message' => "Hasil perbandingan kriteria AHP Anda untuk periode {$this->tahun} memiliki nilai CR > 0.1. Silakan tinjau kembali perbandingan Anda.",
            'url'     => route('ketua-tim.dashboard'),
            'icon'    => 'bell',
            'type'    => 'warning'
        ];
    }
}
