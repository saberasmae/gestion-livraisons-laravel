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
        Schema::create('moyn_transps', function (Blueprint $table) {
            $table->id(); 
            $table->string('matricule')->unique();
            $table->unsignedBigInteger('id_poid_taraifs');
            $table->string('type');
            $table->timestamps();

            // Clé étrangère
            $table->foreign('id_poid_taraifs')->references('id')->on('poid_taraifs')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moyn_transps');
    }
};
