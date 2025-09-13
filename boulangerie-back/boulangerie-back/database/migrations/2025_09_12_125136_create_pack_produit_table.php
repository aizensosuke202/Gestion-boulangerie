<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pack_produit', function (Blueprint $table) {
            $table->id();
            // 'pack_id' est l'ID du produit qui EST un pack
            // Ligne à modifier
        $table->foreignId('pack_id')
              ->constrained('produits')
              ->onDelete('cascade'); // <-- AJOUTER CETTE LIGNE

        // On peut aussi l'ajouter ici pour la propreté
        $table->foreignId('produit_id')
              ->constrained('produits')
              ->onDelete('cascade');

        $table->integer('quantite')->default(1);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pack_produit');
    }
};
