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
        Schema::create('schooling_slices', function (Blueprint $table) {
            $table->string('level_id',100);
            $table->string('denomination_tranche',100);
            $table->integer('amount_slice');
            $table->date('date_borderline');
        
            $table->primary(['level_id', 'denomination_tranche']);
            $table->foreign('level_id')->references('id')->on('study_levels');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scol_slice');
    }
};
