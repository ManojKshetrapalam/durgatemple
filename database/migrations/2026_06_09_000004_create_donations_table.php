<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('donation_number')->unique();
            $table->foreignId('devotee_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('temple_id')->constrained('temples')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method'); // 'UPI', 'Card', 'Net Banking', etc.
            $table->string('transaction_id')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
