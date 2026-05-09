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

                if (!Schema::hasColumn('bookings', 'stripe_session_id')) {
                    $table->string('stripe_session_id')
                        ->nullable()
                        ->after('status');
                }

                if (!Schema::hasColumn('bookings', 'stripe_payment_intent')) {
                    $table->string('stripe_payment_intent')
                        ->nullable()
                        ->after('stripe_session_id');
                }

                if (!Schema::hasColumn('bookings', 'payment_status')) {
                    $table->enum('payment_status', [
                        'unpaid',
                        'paid',
                        'refunded'
                    ])
                    ->default('unpaid')
                    ->after('stripe_payment_intent');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {

                if (Schema::hasColumn('bookings', 'stripe_session_id')) {
                    $table->dropColumn('stripe_session_id');
                }

                if (Schema::hasColumn('bookings', 'stripe_payment_intent')) {
                    $table->dropColumn('stripe_payment_intent');
                }

                if (Schema::hasColumn('bookings', 'payment_status')) {
                    $table->dropColumn('payment_status');
                }
            });
        }
    }
};