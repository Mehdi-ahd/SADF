<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolingSlice extends Model
{
    use HasFactory;

    protected $fillable = [
        'level_id',
        'denomination_tranche',
        'amount_slice',
        'date_borderline'
    ];

    protected $casts = [
        'date_borderline' => 'date',
    ];

    public function level()
    {
        return $this->belongsTo(StudyLevel::class);
    }
}