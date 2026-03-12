<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reservation_materiel', function (Blueprint $table) {
            $table->foreignId('reservation_id')->constrained('reservations')->onDelete('cascade');
            $table->foreignId('materiel_id')->constrained('materiels')->onDelete('restrict');
            $table->primary(['reservation_id', 'materiel_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservation_materiel');
    }
};
