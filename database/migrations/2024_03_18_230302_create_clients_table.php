<?php

use App\Models\Nationalite;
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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->foreignIdFor(Nationalite::class);
            $table->string('contact')->nullable();
            $table->string('profession')->nullable();
            $table->string('adresse')->nullable();
            $table->integer('numCarte')->nullable();
            $table->string('email')->nullable();
            $table->string('urlCarte')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
