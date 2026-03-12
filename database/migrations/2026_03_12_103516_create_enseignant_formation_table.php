<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('enseignant_formation', function (Blueprint $table) {
            $table->foreignId('enseignant_id')->constrained('enseignants')->onDelete('cascade');
            $table->foreignId('formation_id')->constrained('formations')->onDelete('cascade');
            $table->primary(['enseignant_id', 'formation_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('enseignant_formation');
    }
};
