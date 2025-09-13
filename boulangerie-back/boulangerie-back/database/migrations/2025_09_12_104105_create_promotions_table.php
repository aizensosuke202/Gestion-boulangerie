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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); 
            $table->text('description')->nullable();
            $table->decimal('reduction_pourcentage', 5, 2); 
        
        // Une promotion peut être liée à UN produit OU UNE catégorie.
        // On utilise nullable() pour permettre de ne remplir que l'un des deux.
            $table->foreignId('produit_id')->nullable()->constrained('produits')->onDelete('cascade');
            $table->foreignId('categorie_id')->nullable()->constrained('categories')->onDelete('cascade');

            $table->timestamp('date_debut'); // Date de début de validité
            $table->timestamp('date_fin');   // Date de fin de validité

            $table->boolean('active')->default(true); // Pour activer/désactiver manuellement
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
        Schema::dropIfExists('promotions');
    }
};


