<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    protected $fillable = ['name', 'description', 'user_id'];

    // El supervisor/usuario que creó el tablero
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // El tablero contiene muchas tareas
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // El tablero tiene reportes de avance
    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
