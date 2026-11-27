<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Rend administrables les derniers textes codés en dur :
 * accroche de l'accueil, formules tarifaires des services et blocs éditoriaux des pages.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuration_portfolios', function (Blueprint $table) {
            $table->string('accroche')->nullable()->after('signature');
            $table->text('sous_accroche')->nullable()->after('accroche');
            $table->string('photo')->nullable()->after('sous_accroche');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->json('formules')->nullable()->after('exemples');
        });

        Schema::create('elements_page', function (Blueprint $table) {
            $table->id();
            $table->string('groupe', 30)->index();
            $table->string('titre');
            $table->text('texte')->nullable();
            $table->string('image')->nullable();
            $table->boolean('actif')->default(true)->index();
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('elements_page');

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('formules');
        });

        Schema::table('configuration_portfolios', function (Blueprint $table) {
            $table->dropColumn(['accroche', 'sous_accroche', 'photo']);
        });
    }
};
