<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique(); // Unique session identifier for each chat session
            $table->string('name')->nullable(); // Optional user name
            $table->string('email')->nullable(); // Optional user email
            $table->string('phone')->nullable(); // Optional user phone
            $table->boolean('is_active')->default(true); // Whether the chat is active
            $table->boolean('needs_admin_response')->default(false); // Whether admin needs to respond
            $table->timestamp('last_activity_at')->nullable(); // Last message timestamp
            $table->timestamps();
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_id')->constrained()->onDelete('cascade');
            $table->enum('sender', ['user', 'admin', 'ai']); // Message sender
            $table->text('message'); // Message content
            $table->boolean('is_read')->default(false); // Whether message is read by admin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chats');
    }
};
