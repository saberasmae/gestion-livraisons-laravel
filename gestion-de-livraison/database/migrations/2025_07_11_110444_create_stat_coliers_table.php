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
        Schema::create('stat_coliers', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('id_livraison');
            $table->unsignedBigInteger('id_colier');
            $table->string('statut');
            $table->timestamps();

            // Clés étrangères
            $table->foreign('id_livraison')->references('id')->on('livraisons')->onDelete('cascade');
            $table->foreign('id_colier')->references('id')->on('coliers')->onDelete('cascade');
       
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stat_coliers');
    }
};
