<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('temples', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('location');
            $table->time('opening_time');
            $table->time('closing_time');
            $table->string('image_path')->nullable();
            $table->string('theme_tint')->default('default'); // 'durga', 'shiva', 'vishnu', 'ganesha', 'default'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temples');
    }
};
