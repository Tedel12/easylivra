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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(false);
            $table->string('nom')->nullable(false);
            $table->text('photo')->nullable();
            $table->decimal('prix', 8, 2)->nullable(false);
            $table->boolean('disponibilite')->default(true)->nullable(false);
            $table->decimal('prix_livraison', 8, 2)->nullable(false);
            $table->string('lien_commande')->unique()->nullable(false);
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
