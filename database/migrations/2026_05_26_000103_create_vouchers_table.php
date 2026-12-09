<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_code')->unique();
            $table->foreignId('package_id')->constrained('internet_plans')->cascadeOnDelete();
            $table->decimal('price', 8, 2);
            $table->enum('status', ['active', 'used', 'expired'])->default('active');
            $table->string('recipient_phone')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->date('expiry_date')->nullable();
            $table->date('purchased_date')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('reference_number')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('payment_reference')->nullable();
            $table->unsignedInteger('resent_count')->default(0);
            $table->string('batch_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};