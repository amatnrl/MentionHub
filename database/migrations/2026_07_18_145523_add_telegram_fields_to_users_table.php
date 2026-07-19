<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('telegram_user_id')->nullable()->unique()->after('email');
            $table->string('telegram_username')->nullable()->after('telegram_user_id');
            $table->string('telegram_link_code')->nullable()->unique()->after('telegram_username');
            $table->timestamp('telegram_link_code_expires_at')->nullable()->after('telegram_link_code');
            $table->boolean('telegram_dm_notifications_enabled')->default(false)->after('telegram_link_code_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'telegram_user_id',
                'telegram_username',
                'telegram_link_code',
                'telegram_link_code_expires_at',
                'telegram_dm_notifications_enabled',
            ]);
        });
    }
};
