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
        Schema::create('officers', function (Blueprint $table) {
            $table->id('officer_id');
            $table->string('officer_name', 100);
            $table->string('email')->unique();
            $table->enum('gender', ['Male', 'Female']);
            $table->date('dob');
            $table->date('hire_date');
            $table->string('position', 100);
            $table->text('description')->nullable();
            $table->foreignId('dept_id')
                ->constrained('departments', 'dept_id')
                ->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officers');
    }
};
