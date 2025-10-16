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
        Schema::create('soldes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(false);
            $table->decimal('montant', 8, 2)->nullable(false);
            $table->enum('type', ['retrait', 'credit'])->nullable(false);
            $table->enum('statut', ['en_attente', 'valide'])->default('en_attente')->nullable(false);
            $table->string('compte_momo')->nullable(false);
            $table->dateTime('date_transaction')->nullable(false);
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soldes');
    }
};
