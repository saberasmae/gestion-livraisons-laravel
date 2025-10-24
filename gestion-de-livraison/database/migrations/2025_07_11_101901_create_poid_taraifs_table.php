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
        Schema::create('poid_taraifs', function (Blueprint $table) {
             $table->id(); // Clé primaire auto-incrémentée
            $table->decimal('poids_min', 8, 2);
            $table->decimal('poids_max', 8, 2);
            $table->decimal('prix', 10, 2);
            $table->string('ville');
            $table->timestamps(); // created_at et updated_at
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poid_taraifs');
    }
    
};
