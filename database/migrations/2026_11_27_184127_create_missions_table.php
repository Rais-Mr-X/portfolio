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
        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_crm_id')->nullable()->constrained('contacts_crm')->nullOnDelete();
            $table->string('titre');
            $table->string('domaine', 80)->nullable();
            $table->string('statut', 30)->index();
            $table->text('description')->nullable();
            $table->decimal('montant', 12, 2)->nullable();
            $table->string('devise', 3)->default('USD');
            $table->decimal('montant_encaisse', 12, 2)->default(0);
            $table->date('date_debut')->nullable();
            $table->date('echeance')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
