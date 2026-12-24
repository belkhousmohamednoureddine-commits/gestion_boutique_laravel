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
        Schema::create('fournisseur_produit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained('produit')->cascadeOnDelete();
            $table->foreignId('fournisseur_id')->constrained('fournisseur')->cascadeOnDelete();
            $table->unique(['produit_id', 'fournisseur_id']);
            $table->decimal('prix_achat',20,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fournisseur_produit');
    }
};
