<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('darshan_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique();
            $table->foreignId('devotee_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('temple_id')->constrained('temples')->onDelete('cascade');
            $table->date('booking_date');
            $table->string('time_slot'); // 'Morning', 'Afternoon', 'Evening'
            $table->integer('number_of_devotees')->default(1);
            $table->string('status')->default('pending'); // 'pending', 'accepted', 'rejected'
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('darshan_bookings');
    }
};
