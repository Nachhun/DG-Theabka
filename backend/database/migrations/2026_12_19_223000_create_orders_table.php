<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (! Schema::hasColumn('events', 'is_paid')) {
                $table->boolean('is_paid')->default(false)->after('status');
            }
            if (! Schema::hasColumn('events', 'plan_code')) {
                $table->string('plan_code', 32)->default('free')->after('is_paid');
            }
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 32)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('plan_code', 32)->default('standard');
            $table->decimal('amount_usd', 8, 2)->default(9.00);
            $table->string('payment_method', 40)->default('ABA_KHQR');
            $table->string('payment_slip_url', 500)->nullable();
            $table->string('transaction_ref', 120)->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->text('admin_note')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['event_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');

        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'plan_code')) {
                $table->dropColumn('plan_code');
            }
            if (Schema::hasColumn('events', 'is_paid')) {
                $table->dropColumn('is_paid');
            }
        });
    }
};
