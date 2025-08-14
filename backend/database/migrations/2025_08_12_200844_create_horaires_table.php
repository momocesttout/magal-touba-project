<?php
// database/migrations/xxxx_xx_xx_create_horaires_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('horaires', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->enum('type', ['priere', 'ceremonie', 'conference', 'visite', 'transport', 'repas', 'autre']);
            $table->date('date');
            $table->time('heure_debut');
            $table->time('heure_fin')->nullable();
            $table->string('lieu');
            $table->text('details')->nullable();
            $table->enum('priorite', ['basse', 'normale', 'haute', 'urgente'])->default('normale');
            $table->boolean('obligatoire')->default(false);
            $table->boolean('est_active')->default(true);
            $table->json('destinataires')->nullable(); // Pour cibler certains groupes de pèlerins
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('horaires');
    }
};