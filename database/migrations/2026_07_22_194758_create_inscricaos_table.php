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
        Schema::create('inscricaos', function (Blueprint $table) {
            $table->id();
            $table-> foreignId('usuario_id')
            ->constrained('usuarios')
            ->onDelete('cascade'); //Rn 09

            $table->foreignId('evento_id')
            ->constrained('eventos')->onDelete();
 
            $table->timestamps();
            $table->unique(['usuario_id', 'evento_id']); //RN 05 ('nao permite que o usuario cadastre 2x')
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscricaos');
    }
};
