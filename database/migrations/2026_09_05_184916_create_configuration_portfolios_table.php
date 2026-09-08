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
        Schema::create('configuration_portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('nom_complet');
            $table->string('titre_professionnel');
            $table->text('biographie_courte');
            $table->longText('biographie_complete');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('ville')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('github')->nullable();
            $table->string('cv')->nullable();
            $table->json('statistiques')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuration_portfolios');
    }
};
