<?php

use App\Models\Dossier;
use App\Models\User;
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
        Schema::create('renvoies', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Dossier::class)->constrained();
            $table->foreignIdFor(User::class)->constrained();
            $table->date('date_renvoie')->nullable();
            $table->time('heure_renvoie')->nullable();
            $table->text('commentaire')->nullable();
            $table->integer('tenue')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('renvoies');
    }
};
