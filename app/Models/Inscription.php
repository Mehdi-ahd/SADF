<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'student_id',
        'level_id',
        'school_id',
        'year',
        'date_inscription',
        'type_inscription'
    ];

    protected $casts = [
        'date_inscription' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function level()
    {
        return $this->belongsTo(StudyLevel::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}