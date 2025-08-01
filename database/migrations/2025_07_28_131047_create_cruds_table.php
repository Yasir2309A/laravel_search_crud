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
        Schema::create('cruds', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullabel('false');
            $table->string('email')->unique()->nullabel('false');
            $table->string('phone')->nullable()->nullabel('false');
            $table->string('password')->nullabel('false'); // Use string for password
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullabel('false');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cruds');
    }
};
