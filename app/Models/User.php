<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    protected $table = 'users'; // facultatif, Laravel le devine avec le nom du modèle

    public $timestamps = false; // car tu n'as pas de champ `updated_at`

    protected $fillable = [
        'lastname',
        'firstname',
        'email',
        'phone',
        'password',
        'created_at',
    ];

    public function ConnectionHistory() 
    {
        return $this->hasMany(ConnectionHistory::class, "user_id");
    }
}