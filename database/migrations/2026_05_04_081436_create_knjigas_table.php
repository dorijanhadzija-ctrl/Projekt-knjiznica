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
    Schema::create('knjige', function (Blueprint $table) {
        $table->id();
        $table->foreignId('autor_id')->constrained('autori')->onDelete('cascade');
        $table->string('naslov');
        $table->integer('godina');
        $table->string('zanr');
        $table->text('opis')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knjigas');
    }
};
