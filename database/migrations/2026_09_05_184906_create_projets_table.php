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
        Schema::create('projets', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('slug')->unique();
            $table->string('nature', 30)->index();
            $table->string('statut', 30)->index();
            $table->unsignedSmallInteger('annee')->nullable();
            $table->text('extrait');
            $table->text('contexte')->nullable();
            $table->text('probleme')->nullable();
            $table->text('solution')->nullable();
            $table->json('fonctionnalites')->nullable();
            $table->text('role')->nullable();
            $table->text('enseignements')->nullable();
            $table->text('impact')->nullable();
            $table->string('image')->nullable();
            $table->string('lien_projet')->nullable();
            $table->string('lien_depot')->nullable();
            $table->json('technologies')->nullable();
            $table->boolean('mis_en_avant')->default(false)->index();
            $table->boolean('publie')->default(false)->index();
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projets');
    }
};
