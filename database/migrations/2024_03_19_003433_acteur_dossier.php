<?php

use App\Models\Acteur;
use App\Models\Dossier;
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
        Schema::create('acteur_dossier', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Acteur::class);
            $table->foreignIdFor(Dossier::class);
            $table->string('role');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acteur_dossier');
    }
};
