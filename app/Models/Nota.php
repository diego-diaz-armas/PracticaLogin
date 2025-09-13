<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
        protected $fillable = ['titulo', 'contenido', 'publica', 'user_id'];

    // Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
