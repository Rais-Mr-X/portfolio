<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sécurité : adresse d'alerte et de double authentification, journal des connexions,
 * adresses IP bloquées par les pièges à robots.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuration_portfolios', function (Blueprint $table) {
            $table->string('email_securite')->nullable()->after('email');
        });

        Schema::create('journal_connexions', function (Blueprint $table) {
            $table->id();
            $table->string('evenement', 40)->index();
            $table->string('email')->nullable();
            $table->string('ip', 45)->index();
            $table->string('agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('ips_bloquees', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->unique();
            $table->string('motif', 60);
            $table->string('chemin', 500)->nullable();
            $table->string('agent', 500)->nullable();
            $table->timestamp('bloquee_jusqua')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ips_bloquees');
        Schema::dropIfExists('journal_connexions');

        Schema::table('configuration_portfolios', function (Blueprint $table) {
            $table->dropColumn('email_securite');
        });
    }
};
