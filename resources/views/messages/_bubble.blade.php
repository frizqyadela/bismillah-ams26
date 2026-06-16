@php
    $isMe = $msg->sender_id === Auth::id();
@endphp
<div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }} mb-4 msg-bubble" data-msg-id="{{ $msg->id_message }}">
    <div class="max-w-[75%]">
        <div class="px-4 py-2 rounded-2xl text-sm shadow-sm {{ $isMe ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-gray-100 text-gray-800 rounded-tl-none' }}">
            @if($msg->image)
                <div class="mb-2 -mx-1">
                    <a href="{{ asset('storage/' . $msg->image) }}" target="_blank">
                        <img src="{{ asset('storage/' . $msg->image) }}" alt="Image" class="rounded-lg max-w-full h-auto cursor-pointer hover:opacity-90 transition shadow-sm">
                    </a>
                </div>
            @endif
            @if($msg->content)
                {!! nl2br(e($msg->content)) !!}
            @endif
        </div>
        <p class="text-[10px] text-gray-400 mt-1 {{ $isMe ? 'text-right' : 'text-left' }}">
            {{ $msg->created_at->format('H:i') }}
            @if($isMe)
                <span class="ml-1 text-blue-400 {{ $msg->read_at ? 'text-blue-600' : '' }}">
                    @if($msg->read_at)
                        <svg class="w-3 h-3 inline" fill="currentColor" viewBox="0 0 24 24"><path d="M18 7l-1.41-1.41-6.34 6.34 1.41 1.41L18 7zm4.24-1.41L11.66 16.17 7.48 12l-1.41 1.41L11.66 19l12-12-1.42-1.41zM1 12l1.41-1.41L5.67 13.5l-1.41 1.41L1 12z"/></svg>
                    @else
                        <svg class="w-3 h-3 inline" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    @endif
                </span>
            @endif
        </p>
    </div>
</div>
