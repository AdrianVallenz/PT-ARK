@extends('layouts.admin')

@section('title', 'Chat Details - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.chats.index') }}" class="text-brand-red hover:text-brand-red-dark text-sm mb-2 inline-block">← Back to Chats</a>
            <h1 class="text-2xl font-bold text-slate-100 dark:text-slate-100 text-slate-900">Chat with {{ $chat->name ?? 'Guest' }}</h1>
            <p class="text-sm text-brand-light-grey mt-1">{{ $chat->email ?? 'No email' }} • {{ $chat->phone ?? 'No phone' }}</p>
        </div>
        @if($chat->needs_admin_response)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-brand-red/10 border border-brand-red/20 text-brand-red">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                Needs Response
            </span>
        @endif
    </div>

    <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/50 overflow-hidden">
        <!-- Chat Messages -->
        <div id="chat-messages" class="h-96 overflow-y-auto p-6 space-y-4 bg-slate-50 dark:bg-slate-900">
            @forelse($chat->messages as $message)
                <div class="flex items-start gap-3 {{ $message->sender === 'user' ? 'flex-row-reverse' : '' }}">
                    @if($message->sender === 'user')
                        <div class="w-8 h-8 rounded-full bg-slate-300 dark:bg-slate-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div class="bg-brand-red text-white rounded-lg p-3 max-w-[70%] shadow-sm">
                            <p class="text-sm">{{ $message->message }}</p>
                            <p class="text-xs text-white/70 mt-1">{{ $message->created_at->format('H:i') }}</p>
                        </div>
                    @elseif($message->sender === 'admin')
                        <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="bg-green-500 text-white rounded-lg p-3 max-w-[70%] shadow-sm">
                            <p class="text-sm">{{ $message->message }}</p>
                            <p class="text-xs text-white/70 mt-1">{{ $message->created_at->format('H:i') }} • Admin</p>
                        </div>
                    @else
                        <div class="w-8 h-8 rounded-full bg-brand-red flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        </div>
                        <div class="bg-white dark:bg-slate-800 rounded-lg p-3 max-w-[70%] shadow-sm">
                            <p class="text-sm text-slate-700 dark:text-slate-300">{{ $message->message }}</p>
                            <p class="text-xs text-brand-light-grey mt-1">{{ $message->created_at->format('H:i') }} • AI</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center text-brand-light-grey py-12">
                    <p>No messages yet</p>
                </div>
            @endforelse
        </div>

        <!-- Admin Response Form -->
        <div class="p-4 border-t border-slate-800/50 bg-white dark:bg-slate-900">
            <form id="admin-chat-form" action="{{ route('admin.chats.message', $chat) }}" method="POST" class="flex gap-2">
                @csrf
                <input type="text" name="message" placeholder="Type your response..." class="flex-1 px-4 py-3 rounded-lg border border-slate-800/50 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-brand-red transition" required>
                <button type="submit" class="px-6 py-3 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white text-sm font-semibold transition">
                    Send Response
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Auto-scroll to bottom of chat
    const chatMessages = document.getElementById('chat-messages');
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Handle form submission with AJAX
    document.getElementById('admin-chat-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                form.reset();
                location.reload(); // Reload to show new message
            }
        } catch (error) {
            console.error('Error sending message:', error);
            alert('Failed to send message. Please try again.');
        }
    });
</script>
@endsection
