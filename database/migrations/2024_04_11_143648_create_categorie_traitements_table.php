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
        Schema::create('categorie_traitements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categorie_dossier_id')->constrained()->cascadeOnDelete();
            $table->foreignId('traitement_id')->constrained()->cascadeOnDelete();
            $table->integer('rang')->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorie_traitements');
    }
};
