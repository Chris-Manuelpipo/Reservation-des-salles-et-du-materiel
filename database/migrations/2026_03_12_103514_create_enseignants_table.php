<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('enseignants', function (Blueprint $table) {
            $table->id(); // cela crée une colonne 'id' auto-incrément
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('num_tel')->unique();
            $table->string('mot_de_passe');
            $table->timestamps(); // created_at et updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('enseignants');
    }
};
