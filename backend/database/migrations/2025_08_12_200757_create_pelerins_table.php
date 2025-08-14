<?php
// database/migrations/xxxx_xx_xx_create_pelerins_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pelerins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('numero_pelerin')->unique(); // Numéro d'identification du pèlerin
            $table->string('prenom');
            $table->string('nom');
            $table->date('date_naissance')->nullable();
            $table->enum('sexe', ['M', 'F'])->nullable();
            $table->string('nationalite')->nullable();
            $table->string('ville_origine')->nullable();
            $table->string('contact_urgence')->nullable();
            $table->text('besoins_speciaux')->nullable(); // Handicap, maladie, etc.
            $table->enum('statut', ['actif', 'inactif', 'suspendu'])->default('actif');
            $table->date('date_arrivee')->nullable();
            $table->date('date_depart')->nullable();
            $table->string('lieu_hebergement')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pelerins');
    }
};