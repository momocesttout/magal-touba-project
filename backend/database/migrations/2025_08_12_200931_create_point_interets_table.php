<?php
// database/migrations/xxxx_xx_xx_create_point_interets_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('point_interets', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description');
            $table->enum('type', ['mosquee', 'mausolee', 'ecole', 'hotel', 'restaurant', 'hopital', 'transport', 'commerce', 'historique', 'autre']);
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('adresse')->nullable();
            $table->string('telephone')->nullable();
            $table->json('horaires_ouverture')->nullable();
            $table->json('services')->nullable(); // Services disponibles
            $table->string('image_url')->nullable();
            $table->json('images')->nullable(); // Galerie d'images
            $table->integer('note_moyenne')->default(0); // Note sur 5
            $table->integer('nombre_avis')->default(0);
            $table->boolean('est_accessible_handicap')->default(false);
            $table->boolean('est_active')->default(true);
            $table->integer('ordre_affichage')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('point_interets');
    }
};