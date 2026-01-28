<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'board_id',
        'tasks_completed',
        'tasks_pending',
        'feedback'
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }
}
