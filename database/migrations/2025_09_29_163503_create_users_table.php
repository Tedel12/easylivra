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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['vendeur', 'client', 'livreur'])->nullable(false);
            $table->string('nom')->nullable(false);
            $table->string('prenom')->nullable(false);
            $table->string('telephone')->unique()->nullable(false);
            $table->string('email')->unique()->nullable();
            $table->string('mot_de_passe')->nullable(false);
            $table->string('code_verification_sms')->nullable();
            $table->boolean('verifie_sms')->default(false)->nullable(false);
            $table->enum('statut', ['actif', 'inactif'])->default('actif')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
