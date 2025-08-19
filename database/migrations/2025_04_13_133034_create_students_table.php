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
        Schema::create('students', function (Blueprint $table) {
            $table->string('id')->primary(); // clé générée par toi-même
            $table->string('lastname');
            $table->string('firstname');
            $table->enum('sex', ['M', 'F']);
            $table->date('birthyear');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('id_father');
            $table->string('id_mother');
        
            $table->foreign('id_father')->references('id')->on('parents');
            $table->foreign('id_mother')->references('id')->on('parents');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
