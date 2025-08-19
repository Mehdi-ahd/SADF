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
        Schema::create('factures', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('inscription_id');
            $table->date('paiement_day');
            $table->integer('amount');
            $table->string('mode_id');
        
            $table->foreign('inscription_id')->references('id')->on('inscriptions');
            $table->foreign('mode_id')->references('id')->on('payement_modes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facture');
    }
};
