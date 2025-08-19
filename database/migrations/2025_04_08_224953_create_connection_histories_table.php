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
        Schema::create('connection_histories', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->timestamp('connected_at')->useCurrent(); // utilise CURRENT_TIMESTAMP par défaut
            $table->string('method');
            $table->primary(['user_id', 'connected_at']);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connexion_history');
    }
};
