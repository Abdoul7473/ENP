<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perm extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'eleve_id',
        'debut',
        'fin',
        'numero',
        'lieu',
        'motif',
        'heure_arrive',
        'nombre'
    ];
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }
}
