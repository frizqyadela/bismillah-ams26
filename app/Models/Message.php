<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class Message extends Model
{
    use HasFactory, HasUuids;
 
    protected $table = 'messages';
    protected $primaryKey = 'id_message';

    protected $fillable = ['sender_id', 'receiver_id', 'content', 'image', 'read_at'];
 
    protected $casts = [
        'read_at' => 'datetime',
    ];
 
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id', 'id_user');
    }
 
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id', 'id_user');
    }
}
