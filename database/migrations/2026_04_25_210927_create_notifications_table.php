<?php
 namespace App\Notifications;

 use Illuminate\Bus\Queueable;
 use Illuminate\Notifications\Notification;

 class FaseBaruNotification extends Notification
 {
     use Queueable;
     protected $tahun;

     public function __construct($tahun)
     {
         $this->tahun = $tahun;
     }

     public function via($notifiable)
     {
         return ['database']; // Hanya simpan ke database
     }

     public function toArray($notifiable)
     {
         return [
             'title'   => 'Jadwal AMS Diperbarui!',
             'message' => 'Admin telah membuka fase penilaian untuk periode ' . $this->tahun . '. Segera selesaikan tugas Anda sebelum batas waktu.',
         ];
     }
 }