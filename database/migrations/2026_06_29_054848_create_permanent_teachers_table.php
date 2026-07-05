<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permanent_teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->default('Teacher'); // Teacher or Staff
            $table->date('start_date');   // Contract start, set by CAO
            $table->tinyInteger('grade')->default(0); // 0–8
            // Tracks when grade was last increased (null = never increased)
            $table->date('last_grade_increase')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permanent_teachers');
    }
};