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
        Schema::create('wa_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('wa_chat_id')->nullable()->constrained('wa_chats')->onDelete('set null');
            $table->enum('type', ['success', 'error', 'warning', 'info'])->default('info');
            $table->string('action');
            $table->text('message');
            $table->text('data')->nullable(); // JSON data tambahan
            $table->string('error_code')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wa_logs');
    }
};
