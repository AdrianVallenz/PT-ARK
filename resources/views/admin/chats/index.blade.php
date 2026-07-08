@extends('layouts.admin')

@section('title', 'Chat Management - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-100 dark:text-slate-100 text-slate-900">Chat Management</h1>
        <p class="text-sm text-brand-light-grey mt-1">Kelola percakapan customer service</p>
    </div>

    <div class="glass-card dark:glass-card glass-card-light rounded-xl border border-slate-800/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-800/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white dark:text-slate-300 text-black uppercase tracking-wider">User</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white dark:text-slate-300 text-black uppercase tracking-wider">Last Message</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white dark:text-slate-300 text-black uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white dark:text-slate-300 text-black uppercase tracking-wider">Last Activity</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-white dark:text-slate-300 text-black uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/50">
                    @forelse($chats as $chat)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-brand-red/20 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-white dark:text-slate-300 text-black">{{ $chat->name ?? 'Guest' }}</p>
                                        <p class="text-xs text-brand-light-grey">{{ $chat->email ?? 'No email' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-white dark:text-slate-300 text-black max-w-xs truncate">
                                    {{ $chat->latestMessage ? Str::limit($chat->latestMessage->message, 50) : 'No messages' }}
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                @if($chat->needs_admin_response)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-brand-red/10 border border-brand-red/20 text-brand-red">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                                        Needs Response
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-500/10 border border-green-500/20 text-green-400">
                                        Resolved
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-brand-light-grey">{{ $chat->last_activity_at ? $chat->last_activity_at->diffForHumans() : 'Never' }}</p>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.chats.show', $chat) }}" class="px-3 py-1.5 rounded-lg bg-brand-red hover:bg-brand-red-dark text-white text-xs font-semibold transition">
                                        View Chat
                                    </a>
                                    <form action="{{ route('admin.chats.destroy', $chat) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this chat?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-700/50 hover:border-brand-red text-white dark:text-slate-300 text-black hover:text-brand-red text-xs font-semibold transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="text-brand-light-grey">No chats found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
