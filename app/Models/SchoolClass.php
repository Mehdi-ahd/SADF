<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'capacity'
    ];

    public function levels()
    {
        return $this->belongsToMany(StudyLevel::class, 'classes_distribution')
                    ->withPivot('year')
                    ->withTimestamps();
    }

    public function students()
    {
        return $this->hasManyThrough(
            Student::class,
            Inscription::class,
            'class_id', // Clé étrangère sur inscriptions
            'id', // Clé locale sur students
            'id', // Clé locale sur school_classes
            'student_id' // Clé étrangère sur inscriptions
        );
    }
}