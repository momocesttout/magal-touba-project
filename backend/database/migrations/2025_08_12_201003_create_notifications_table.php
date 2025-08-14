<?php
// database/migrations/xxxx_xx_xx_create_notifications_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('contenu');
            $table->enum('type', ['info', 'alerte', 'urgence', 'rappel', 'annonce']);
            $table->enum('priorite', ['basse', 'normale', 'haute', 'critique'])->default('normale');
            $table->json('destinataires')->nullable(); // IDs des utilisateurs ou groupes
            $table->timestamp('date_envoi')->nullable();
            $table->timestamp('date_expiration')->nullable();
            $table->boolean('est_lue')->default(false);
            $table->boolean('envoyer_push')->default(true);
            $table->boolean('envoyer_email')->default(false);
            $table->boolean('afficher_popup')->default(false);
            $table->json('metadata')->nullable(); // Données supplémentaires
            $table->foreignId('expediteur_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('statut', ['brouillon', 'programmee', 'envoyee', 'expiree'])->default('brouillon');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};