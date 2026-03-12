<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    use HasFactory;

    protected $table = 'materiels';
    protected $fillable = ['type', 'nom', 'description'];

    public function reservations()
    {
        return $this->belongsToMany(Reservation::class, 'reservation_materiel', 'materiel_id', 'reservation_id');
    }
}