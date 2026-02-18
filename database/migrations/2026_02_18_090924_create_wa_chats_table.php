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
        Schema::create('wa_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('contact_phone');
            $table->text('message');
            $table->enum('direction', ['incoming', 'outgoing'])->default('incoming');
            $table->enum('status', ['pending', 'sent', 'delivered', 'read', 'failed'])->default('pending');
            $table->text('media_url')->nullable();
            $table->string('message_type')->default('text'); // text, image, document, etc
            $table->string('external_id')->nullable(); // ID dari WhatsApp API
            $table->timestamps();
            $table->index(['user_id', 'contact_phone']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wa_chats');
    }
};
