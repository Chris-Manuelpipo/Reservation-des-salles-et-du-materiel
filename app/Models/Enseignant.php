<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Enseignant extends Authenticatable
{
    use Notifiable;

    protected $table = 'enseignants';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'nom', 'prenom', 'email', 'num_tel', 'mot_de_passe'
    ];

    protected $hidden = [
        'mot_de_passe', 'remember_token',
    ];

    // Pour Laravel, le champ du mot de passe doit s'appeler 'password', mais ici c'est 'mot_de_passe'
    // On va redéfinir la méthode getAuthPassword
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    // Relations (à ajouter si ce n'est pas déjà fait)
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'enseignant_id');
    }

    public function formations()
    {
        return $this->belongsToMany(Formation::class, 'enseignant_formation', 'enseignant_id', 'formation_id');
    }

    public function formationsResponsable()
    {
        return $this->hasMany(Formation::class, 'responsable_id');
    }
}