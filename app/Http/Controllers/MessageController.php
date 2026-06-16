<?php
 
namespace App\Http\Controllers;
 
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 
class MessageController extends Controller
{
    /**
     * Tampilkan daftar pesan / Inbox
     */
    public function index(Request $request)
    {
        $users = User::where('id_user', '!=', Auth::id())
                     ->where('status_aktif', true)
                     ->with(['pimpinanTim' => function($q) {
                         $q->whereHas('periode', function($q2) {
                             $q2->where('status', 'aktif');
                         })->with('tim');
                     }])
                     ->withCount(['sentMessages as unread_count' => function($q) {
                         $q->where('receiver_id', Auth::id())->whereNull('read_at');
                      }])
                     ->get()
                     ->map(function($user) {
                         // Cari waktu pesan terakhir (baik kirim maupun terima)
                         $lastMessage = Message::where(function($q) use ($user) {
                             $q->where('sender_id', Auth::id())->where('receiver_id', $user->id_user);
                         })->orWhere(function($q) use ($user) {
                             $q->where('sender_id', $user->id_user)->where('receiver_id', Auth::id());
                         })->latest()->first();
 
                         $user->last_message_at = $lastMessage ? $lastMessage->created_at : null;
                         return $user;
                     })
                     ->sort(function($a, $b) {
                         // Prioritas 1: Unread count
                         if ($a->unread_count !== $b->unread_count) {
                             return $b->unread_count <=> $a->unread_count;
                         }
                         // Prioritas 2: Waktu pesan terakhir
                         if ($a->last_message_at != $b->last_message_at) {
                             return $b->last_message_at <=> $a->last_message_at;
                         }
                         // Prioritas 3: Nama
                         return $a->nama <=> $b->nama;
                     });
 
        $selectedUserId = $request->query('user_id');
        $messages = collect();
        $selectedUser = null;
 
        if ($selectedUserId) {
            $selectedUser = User::findOrFail($selectedUserId);
            
            // Tandai sebagai dibaca
            Message::where('sender_id', $selectedUserId)
                   ->where('receiver_id', Auth::id())
                   ->whereNull('read_at')
                   ->update(['read_at' => now()]);
 
            $messages = Message::where(function($query) use ($selectedUserId) {
                $query->where('sender_id', Auth::id())
                      ->where('receiver_id', $selectedUserId);
            })->orWhere(function($query) use ($selectedUserId) {
                $query->where('sender_id', $selectedUserId)
                      ->where('receiver_id', Auth::id());
            })->orderBy('created_at', 'asc')->get();
        }
 
        return view('messages.index', compact('users', 'messages', 'selectedUserId', 'selectedUser'));
    }
 
    /**
     * Kirim pesan baru via AJAX
     */
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id_user',
            'content'     => 'required_without:image|nullable|string|max:5000',
            'image'       => 'nullable|image|max:5120', // Max 5MB
        ]);
 
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat_images', 'public');
        }
 
        $message = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'content'     => $request->content ?? '',
            'image'       => $imagePath,
        ]);
 
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'html'    => view('messages._bubble', ['msg' => $message])->render()
            ]);
        }
 
        return back();
    }
 
    /**
     * Ambil pesan terbaru (Polling AJAX)
     */
    public function getNewMessages($userId)
    {
        $messages = Message::where('sender_id', $userId)
                           ->where('receiver_id', Auth::id())
                           ->whereNull('read_at')
                           ->get();
        
        foreach ($messages as $m) {
            $m->update(['read_at' => now()]);
        }
 
        $html = '';
        foreach ($messages as $m) {
            $html .= view('messages._bubble', ['msg' => $m])->render();
        }
 
        return response()->json([
            'count' => $messages->count(),
            'html'  => $html
        ]);
    }
}
