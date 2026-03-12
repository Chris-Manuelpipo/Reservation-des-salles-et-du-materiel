<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;

    protected $table = 'formations';
    protected $fillable = ['nom', 'description', 'responsable_id'];

    public function responsable()
    {
        return $this->belongsTo(Enseignant::class, 'responsable_id');
    }

    public function enseignants()
    {
        return $this->belongsToMany(Enseignant::class, 'enseignant_formation', 'formation_id', 'enseignant_id');
    }
}