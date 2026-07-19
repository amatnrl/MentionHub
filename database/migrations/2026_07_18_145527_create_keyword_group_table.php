<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keyword_group', function (Blueprint $table) {
            $table->foreignId('keyword_id')->constrained()->cascadeOnDelete();
            $table->foreignId('telegram_group_id')->constrained()->cascadeOnDelete();
            $table->primary(['keyword_id', 'telegram_group_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keyword_group');
    }
};
