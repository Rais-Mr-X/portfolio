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
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->index();
            $table->string('titre');
            $table->string('organisme');
            $table->text('description')->nullable();
            $table->date('date_obtention')->nullable();
            $table->boolean('en_cours')->default(false);
            $table->string('lien_preuve')->nullable();
            $table->boolean('publie')->default(true)->index();
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
