<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_records', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('email');
            $table->string('phonenumber', 10);
            $table->string('gender', 20);
            $table->string('hobby', 200); // Comma-separated selected hobbies store honge
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_records');
    }
};