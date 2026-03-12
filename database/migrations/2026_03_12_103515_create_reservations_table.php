<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->text('commentaire')->nullable();
            $table->foreignId('enseignant_id')->constrained('enseignants')->onDelete('restrict');
            $table->foreignId('salle_id')->nullable()->constrained('salles')->onDelete('set null');
            $table->timestamps();
            
            // Index
            $table->index(['date_debut', 'date_fin']);
            $table->index('salle_id');
            $table->index('enseignant_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservations');
    }
};
