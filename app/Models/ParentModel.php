<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    use HasFactory;

    protected $table = 'parents'; // Spécifie explicitement le nom de la table

    protected $fillable = [
        'id',
        'lastname',
        'firstname',
        'profession',
        'sex',
        'birthday',
        'phone',
        'email'
    ];

    protected $casts = [
        'birthday' => 'date',
    ];

    // Enfants dont ce parent est le père
    public function childrenAsFather()
    {
        return $this->hasMany(Student::class, 'id_father');
    }

    // Enfants dont ce parent est la mère
    public function childrenAsMother()
    {
        return $this->hasMany(Student::class, 'id_mother');
    }

    // Tous les enfants (père ou mère)
    public function children()
    {
        return $this->childrenAsFather->merge($this->childrenAsMother);
    }
}