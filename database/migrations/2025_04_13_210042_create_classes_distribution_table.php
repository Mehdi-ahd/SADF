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
        Schema::create('classes_distribution', function (Blueprint $table) {
            $table->string('level_id',100);
            $table->string('class_id',100); // numsal
            $table->string('year',50);
        
            $table->primary(['level_id', 'class_id', 'year']);
        
            $table->foreign('level_id')->references('id')->on('study_levels');
            $table->foreign('class_id')->references('id')->on('school_classes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes_distribution');
    }
};
