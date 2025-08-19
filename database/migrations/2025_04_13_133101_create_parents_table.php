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
        Schema::create('parents', function (Blueprint $table) {
            $table->string('id')->primary(); // ID généré par toi
            $table->string('lastname');
            $table->string('firstname');
            $table->string('profession');
            $table->enum('sex', ['M', 'F']);
            $table->date('birthday');
            $table->string('phone');
            $table->string('email')->unique()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parents');
    }
};
