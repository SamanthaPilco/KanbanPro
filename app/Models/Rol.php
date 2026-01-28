<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles'; // Forzamos el nombre de la tabla
    protected $fillable = ['nombre'];

    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
