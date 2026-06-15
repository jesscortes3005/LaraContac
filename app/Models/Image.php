<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Image extends Model
{
    use HasFactory;

    // Permitir la asignación masiva de estos campos desde el controlador
    protected $fillable = [
        'url',
        'imageable_id',
        'imageable_type'
    ];

    /**
     * Obtener el modelo propietario (puede ser User, Contact, etc.).
     * Relación polimórfica inversa.
     */
    public function imageable(): MorphTo 
    {
        return $this->morphTo(Image::class, 'imageable');
    }
}