<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capture_id')->constrained()->cascadeOnDelete();
            $table->bigInteger('tg_message_id');
            $table->string('sender_name')->nullable();
            $table->string('sender_username')->nullable();
            $table->bigInteger('sender_tg_id')->nullable();
            $table->text('text')->nullable();
            $table->string('media_type')->nullable();
            $table->text('media_caption')->nullable();
            $table->boolean('is_trigger')->default(false);
            $table->timestamp('sent_at');
            $table->string('deep_link')->nullable();
            $table->timestamps();

            $table->index(['capture_id', 'sent_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
