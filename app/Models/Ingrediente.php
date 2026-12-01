<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ingrediente extends Model
{
    use HasFactory;

    protected $fillable = [
        'receta_id',
        'nombre',
        'cantidad',
    ];

    public function receta(): BelongsTo
    {
        return $this->belongsTo(Receta::class);
    }
}