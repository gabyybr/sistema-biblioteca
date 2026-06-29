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
    Schema::create('emprestimos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained();     // Campo 1
        $table->foreignId('livro_id')->constrained();    // Campo 2
        $table->date('data_retirada');                    // Campo 3
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emprestimos');
    }
};
