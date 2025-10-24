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
        Schema::create('coliers', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('numero')->unique();
            $table->text('description')->nullable();
            $table->string('statut')->default('en attente');
            $table->text('adresse_recept');
            $table->unsignedBigInteger('id_client');
            $table->unsignedBigInteger('id_moyn_transps');
            $table->timestamps();

            // Clés étrangères
            $table->foreign('id_client')->references('id')->on('clients')->onDelete('cascade');
            $table->foreign('id_moyn_transps')->references('id')->on('moyn_transps')->onDelete('cascade');
       
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coliers');
    }
};
