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
            $table->id();
            $table->date('date_fact');
            $table->string('titre');
            $table->decimal('total_ttc', 10, 2);
            $table->string('reference')->unique();
            $table->unsignedBigInteger('id_colier');
            $table->timestamps();

            // Clé étrangère vers coliers
            $table->foreign('id_colier')->references('id')->on('coliers')->onDelete('cascade');
        
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fatures');
    }
};
