<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users');
            $table->string('business_name');
            $table->string('registration_number', 100)->nullable(); // CAC/RC number
            $table->string('tin', 50)->nullable(); // Tax ID
            $table->string('business_type', 50)->nullable(); // LLC, Enterprise, etc.
            $table->date('incorporation_date')->nullable();
            $table->char('country_code', 2);
            $table->text('address')->nullable();
            $table->string('kyb_status', 20)->default('pending');
            $table->string('identitypass_reference', 100)->nullable();
            $table->jsonb('identitypass_response')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
