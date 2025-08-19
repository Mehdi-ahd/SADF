<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'lastname',
        'firstname',
        'sex',
        'birthyear',
        'phone',
        'email',
        'id_father',
        'id_mother'
    ];

    protected $casts = [
        'birthyear' => 'date',
    ];

    // Relation avec le père
    public function father()
    {
        return $this->belongsTo(ParentModel::class, 'id_father');
    }

    // Relation avec la mère
    public function mother()
    {
        return $this->belongsTo(ParentModel::class, 'id_mother');
    }

    // Inscriptions de l'étudiant
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }

    // Factures de l'étudiant (via les inscriptions)
    public function factures()
    {
        return $this->hasManyThrough(Facture::class, Inscription::class);
    }
}