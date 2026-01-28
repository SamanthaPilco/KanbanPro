<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'board_id',
        'user_id'
    ];

    // La tarea pertenece a un tablero específico
    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    // El usuario responsable de realizar la tarea
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
