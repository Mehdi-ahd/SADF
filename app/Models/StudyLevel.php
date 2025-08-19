<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'frais_scolarite'
    ];

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'classes_distribution')
                    ->withPivot('year')
                    ->withTimestamps();
    }

    public function schoolingSlices()
    {
        return $this->hasMany(SchoolingSlice::class);
    }
}