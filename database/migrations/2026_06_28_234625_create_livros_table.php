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
    Schema::create('livros', function (Blueprint $table) {
        $table->id();
        $table->string('titulo');                                    // Campo 1
        $table->foreignId('editora_id')->constrained('editoras')->onDelete('cascade'); // Campo 2 (Relacionamento 1:N)
        $table->string('capa')->nullable();                          // Campo 3 (Upload exigido no PDF)
        $table->integer('ano');                                      // Campo 4
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livros');
    }
};
