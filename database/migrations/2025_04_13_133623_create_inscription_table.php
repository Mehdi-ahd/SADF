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
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('student_id');
            $table->string('level_id');
            $table->string('school_id');
            $table->string('year');
            $table->date('date_inscription');
            $table->enum('type_inscription', ['nouvelle', 'reinscription']);
            
            $table->foreign('student_id')->references('id')->on('students');
            $table->foreign('level_id')->references('id')->on('study_levels');
            $table->foreign('school_id')->references('id')->on('schools');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscription');
    }
};
