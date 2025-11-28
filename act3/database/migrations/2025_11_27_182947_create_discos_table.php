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
    Schema::create('discos', function (Blueprint $table) {
        $table->id();
        
        // --- TUS 6 CAMPOS ---
        $table->string('genero');          // 1. Título (Texto corto)
        $table->string('autor');           // 2. Autor (Texto corto)
        $table->text('album');       // 3. Descripción (Texto largo)
        $table->integer('paginas');        // 4. Páginas (Número entero)
        $table->decimal('precio', 8, 2);   // 5. Precio (Decimal con 2 centavos)
        $table->boolean('disponible');     // 6. Disponible (Verdadero/Falso)
        // --------------------

        $table->timestamps();
    });
}
};