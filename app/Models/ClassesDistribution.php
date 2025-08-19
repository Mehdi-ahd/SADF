<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassesDistribution extends Model
{
    use HasFactory;

    protected $table = 'classes_distribution';
    
    protected $fillable = [
        'level_id',
        'class_id',
        'year'
    ];

    public function level()
    {
        return $this->belongsTo(StudyLevel::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}