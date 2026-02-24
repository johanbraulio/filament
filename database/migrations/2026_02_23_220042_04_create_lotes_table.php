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
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manzana_id')->constrained('manzanas')->onDelete('cascade');
            $table->foreignId('lote_estado_id')->constrained('lote_estados');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->decimal('superficie', 10, 2);
            $table->decimal('precio', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
