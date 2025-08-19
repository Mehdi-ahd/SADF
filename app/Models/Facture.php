<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'inscription_id',
        'paiement_day',
        'amount',
        'mode_id'
    ];

    protected $casts = [
        'paiement_day' => 'date',
    ];

    public function inscription()
    {
        return $this->belongsTo(Inscription::class);
    }

    public function paymentMode()
    {
        return $this->belongsTo(PayementMode::class, 'mode_id');
    }
}