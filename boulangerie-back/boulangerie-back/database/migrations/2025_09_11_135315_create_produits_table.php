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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->decimal('prix', 10, 2);
            $table->integer('stock')->default(0);
            $table->string('photo')->nullable();
            $table->json('allergenes')->nullable();
            // Crée une colonne 'categorie_id' et la lie à la colonne 'id' de la table 'categories'
            $table->foreignId('categorie_id')->constrained('categories')->onDelete('cascade');
            // 'onDelete('cascade')' signifie que si on supprime une catégorie, tous les produits associés seront aussi supprimés.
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
        Schema::dropIfExists('produits');
    }
};

