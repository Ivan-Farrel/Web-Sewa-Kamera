<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('bookings', 'payment_method')) {
                    $table->string('payment_method', 80)->nullable();
                }
                if (!Schema::hasColumn('bookings', 'escrow_status')) {
                    $table->string('escrow_status', 40)->default('unpaid');
                }
                if (!Schema::hasColumn('bookings', 'late_fee')) {
                    $table->unsignedBigInteger('late_fee')->default(0);
                }
                if (!Schema::hasColumn('bookings', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable();
                }
                if (!Schema::hasColumn('bookings', 'completed_at')) {
                    $table->timestamp('completed_at')->nullable();
                }
            });
        }

        if (!Schema::hasTable('escrow_withdrawals')) {
            Schema::create('escrow_withdrawals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('amount');
                $table->string('bank_name', 60);
                $table->string('account_number', 50);
                $table->string('account_holder', 120);
                $table->string('status', 40)->default('Berhasil Dicairkan');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('escrow_withdrawals');
    }
};