<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
            $table->string('google_id')->nullable()->after('password');
            $table->text('avatar')->nullable()->after('google_id');
            $table->string('provider', 20)->default('password')->after('avatar');
        });

        Schema::create('workspaces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('plan_id', 30)->default('free-trial');
            $table->string('plan_name', 50)->default('Free Trial');
            $table->string('billing', 20)->default('trial');
            $table->timestamp('trial_ends_at')->nullable();
            $table->string('bot_username', 100)->default('FinvaBot');
            $table->string('telegram_user_id', 30)->nullable()->unique();
            $table->boolean('telegram_connected')->default(false);
            $table->timestamp('telegram_connected_at')->nullable();
            $table->string('google_sheet_url', 500)->default('');
            $table->string('google_sheet_name', 120)->default('Finva_Expenses_2026');
            $table->boolean('google_sheet_auto_sync')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workspaces');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'avatar', 'provider']);
            $table->string('password')->nullable(false)->change();
        });
    }
};