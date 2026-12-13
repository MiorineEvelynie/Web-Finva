<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Paket berbayar aktif sampai tanggal ini (diisi saat pembayaran berhasil).
        Schema::table('workspaces', function (Blueprint $table) {
            $table->timestamp('plan_ends_at')->nullable()->after('trial_ends_at');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('reference', 40)->unique();
            $table->string('plan_id', 30);
            $table->string('billing', 20);          // monthly | annual
            $table->unsignedInteger('amount');      // total dibayar, USD
            $table->string('method', 30);           // card | bank_transfer | ewallet
            $table->string('status', 20)->default('paid');
            $table->timestamp('period_starts_at');
            $table->timestamp('period_ends_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');

        Schema::table('workspaces', function (Blueprint $table) {
            $table->dropColumn('plan_ends_at');
        });
    }
};