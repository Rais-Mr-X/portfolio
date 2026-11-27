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
            $table->string('signature')->nullable();
            $table->text('biographie_courte');
            $table->longText('biographie_complete');
            $table->string('email');
            $table->string('whatsapp', 20)->nullable();
            $table->string('ville')->nullable();
            $table->string('disponibilite')->nullable();
            $table->string('cv')->nullable();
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
