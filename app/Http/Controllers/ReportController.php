<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Task;
use App\Models\User;

class ReportController extends Controller
{
    public function index()
    {
        $board = Board::first();
        
        if (!$board) {
            return redirect()->route('dashboard')->with('error', 'No hay tableros activos.');
        }

        // Estadísticas por estado
        $stats = [
            'todo' => Task::where('board_id', $board->id)->where('status', 'Por Hacer')->count(),
            'in_progress' => Task::where('board_id', $board->id)->where('status', 'En Progreso')->count(),
            'done' => Task::where('board_id', $board->id)->where('status', 'Finalizado')->count(),
        ];

        $totalTasks = array_sum($stats);
        $progress = $totalTasks > 0 ? round(($stats['done'] / $totalTasks) * 100) : 0;

        // Estadísticas por prioridad
        $priorityStats = [
            'high' => Task::where('board_id', $board->id)->where('priority', 'Alta')->count(),
            'medium' => Task::where('board_id', $board->id)->where('priority', 'Media')->count(),
            'low' => Task::where('board_id', $board->id)->where('priority', 'Baja')->count(),
        ];

        // Tareas por usuario
        $usersWithTaskCount = User::withCount('tasks')->get();

        return view('dashboard', compact('board', 'stats', 'totalTasks', 'progress', 'priorityStats', 'usersWithTaskCount'));
    }
}
