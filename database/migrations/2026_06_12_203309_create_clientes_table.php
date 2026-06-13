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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_comercial', 150);
            $table->string('rut_comercial', 20)->unique();
            $table->string('direccion', 255);
            $table->enum('categoria', ['Regular', 'Preferencial'])->default('Regular');
            $table->string('contacto_nombre', 150);
            $table->string('contacto_correo', 150);
            $table->decimal('porcentaje_oferta', 5, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
