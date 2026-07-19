<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('captures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('telegram_group_id')->constrained()->cascadeOnDelete();
            $table->bigInteger('trigger_message_id');
            $table->json('matched_keywords');
            $table->string('status')->default('unread');
            $table->boolean('is_starred')->default(false);
            $table->text('note')->nullable();
            $table->timestamp('captured_at');
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'is_starred']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('captures');
    }
};
