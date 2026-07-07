<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'name',
        'email',
        'phone',
        'is_active',
        'needs_admin_response',
        'last_activity_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'needs_admin_response' => 'boolean',
        'last_activity_at' => 'datetime',
    ];

    /**
     * Get the messages for the chat.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    /**
     * Get the latest message for the chat.
     */
    public function latestMessage()
    {
        return $this->hasOne(ChatMessage::class)->latest();
    }

    /**
     * Mark chat as needing admin response.
     */
    public function markNeedsAdminResponse(): void
    {
        $this->update(['needs_admin_response' => true]);
    }

    /**
     * Mark chat as resolved (admin has responded).
     */
    public function markResolved(): void
    {
        $this->update(['needs_admin_response' => false]);
    }
}
