<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Board;
use App\Models\User;

class BoardController extends Controller
{
    /**f
     * Display a listing of the resource.
     */
    public function index()
    {
        $board = Board::first();

        // Si no existe ninguno (primera vez), lo creamos automáticamente
        if (!$board) {
            $board = Board::create([
                'name' => 'Tablero Principal de Trabajo',
                'description' => 'Espacio compartido para todo el equipo',
                'user_id' => Auth::id() // El primer usuario que entre lo "inaugura"
            ]);
        }

        // Redirigimos directamente a la vista del tablero único
        return redirect()->route('boards.show', $board);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Board::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Tablero creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Board $board)
    {
        // 1. Cargamos las tareas agrupadas por estado
        $todo = $board->tasks()->where('status', 'Por Hacer')->get();
        $inProgress = $board->tasks()->where('status', 'En Progreso')->get();
        $done = $board->tasks()->where('status', 'Finalizado')->get();

        // 2. IMPORTANTE: Traer los usuarios para poder asignarlos a las tareas en el modal
        $users = User::all();

        // 3. Pasamos todo a la vista
        return view('boards.show', compact('board', 'todo', 'inProgress', 'done', 'users'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Board $board)
    {
        $board->delete();
        return redirect()->route('boards.index')->with('success', 'Tablero eliminado.');
    }
}
