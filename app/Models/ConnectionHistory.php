<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConnectionHistory extends Model
{
    protected $table = 'connection_histories';
    public $timestamps = false; // On ne veut pas created_at ni updated_at

    protected $primaryKey = ['user_id', 'connected_at'];
    public $incrementing = false; // Car la clé primaire n'est pas un ID auto-incrémenté

    protected $fillable = [
        'user_id',
        'connected_at',
        'method',
    ];

    protected $casts = [
        'connected_at' => 'datetime',
    ];

    /**
     * Indique à Eloquent que la clé primaire est composée
     */
    protected function setKeysForSaveQuery($query)
    {
        return $query->where('user_id', $this->getAttribute('user_id'))
                     ->where('connected_at', $this->getAttribute('connected_at'));
    }

    /**
     * Relation vers l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id");
    }
}

