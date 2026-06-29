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
    Schema::create('autores', function (Blueprint $table) {
        $table->id();
        $table->string('nome');            // Campo 1
        $table->string('foto')->nullable(); // Campo 2 (Upload exigido no PDF)
        $table->string('nacionalidade');    // Campo 3
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autors');
    }
};
