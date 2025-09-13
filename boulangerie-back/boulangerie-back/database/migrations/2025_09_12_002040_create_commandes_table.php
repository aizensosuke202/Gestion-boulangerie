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
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Qui a passé la commande
            $table->decimal('total', 10, 2); // Le montant total de la commande
            $table->enum('statut', ['en_preparation', 'prete', 'en_livraison', 'livree', 'annulee'])->default('en_preparation');
            $table->enum('statut_paiement', ['en_attente', 'paye'])->default('en_attente');
            $table->enum('mode_paiement', ['livraison','en_ligne']);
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
        Schema::dropIfExists('commandes');
    }
};
