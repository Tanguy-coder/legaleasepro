<?php

use App\Models\CategorieDossier;
use App\Models\Client;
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
        Schema::create('dossiers', function (Blueprint $table) {
            $table->id();
            $table->integer('montant');
            $table->integer('reste');
            $table->string('description');
            $table->string('etape');
            $table->foreignIdFor(Client::class);
            $table->foreignIdFor(CategorieDossier::class);
            $table->string('echeance');
            $table->date('date_archivage')->nullable();
            $table->integer('duree_reste')->nullable();  // J'ai pensé qu'une durée n'est pas une date
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dossiers');
    }
};
