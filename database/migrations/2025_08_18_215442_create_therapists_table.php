<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('therapists', function (Blueprint $table) {
            $table->id();
            $table->string('crp')->unique();
            $table->string('full_name');
            $table->string('cpf')->unique();
            $table->string('rg');
            $table->string('address')->nullable();
            $table->string('education')->nullable();
            $table->date('dob')->nullable();
            $table->string('phone')->nullable();
            $table->enum('role', ['Admin', 'User'])->default('User');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('therapists');
    }
};
