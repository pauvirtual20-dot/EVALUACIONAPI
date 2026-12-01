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
            $table->unsignedBigInteger("usuario_id")-> unique();
            $table->string("tipo_de_documento", 30);
            $table->string("numero_documento", 30)-> unique();
            $table->string("nombres", 150);
            $table->string("apellidos", 150);
            $table->string("correo", 255)->unique();
            $table->string("telefono", 30);
            $table->string("direccion", 255);

            $table->softDeletes();
            $table->timestamps();
            
<<<<<<<< HEAD:database/migrations/03_create_clientes_table.php
            $table->foreign("user_id")->references("id")->on("usuarios")->onDelete("cascade");
========
            $table->foreign("usuario_id")->references("id")->on("usuarios")->onDelete("cascade");
>>>>>>>> feature/gaitan:database/migrations/2026_11_30_000001_create_clientes_table.php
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
