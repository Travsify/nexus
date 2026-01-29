<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users');
            $table->foreignUuid('recipient_id')->nullable()->constrained('recipients');
            $table->foreignUuid('business_id')->nullable()->constrained('businesses');
            $table->decimal('amount', 18, 8);
            $table->char('source_currency', 3);
            $table->char('target_currency', 3);
            $table->decimal('exchange_rate', 18, 8);
            $table->decimal('fee', 18, 8);
            $table->decimal('total_amount', 18, 8); // Amount + Fee
            $table->string('status', 20); // pending, processing, completed, failed, cancelled
            $table->string('delivery_method', 30); // bank_transfer, mobile_money
            $table->string('provider_reference', 100)->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
