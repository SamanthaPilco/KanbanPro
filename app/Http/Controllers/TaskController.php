<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        if (!auth()->user()->isSupervisor()) {
            abort(403, 'No tienes permiso para crear tareas.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'board_id' => 'required|exists:boards,id',
            'user_id' => 'required|exists:users,id',
            'priority' => 'required'
        ]);

        Task::create([
            'title' => $request->title,
            'status' => 'Por Hacer', // Siempre inicia en Por Hacer
            'priority' => $request->priority,
            'due_date' => $request->due_date,
            'user_id' => $request->user_id, // Responsable
            'board_id' => $request->board_id,
        ]);

        return redirect()->back()->with('success', 'Tarea creada.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function update(Request $request, Task $task)
    {
        // Si es una petición AJAX (arrastrar y soltar), solo actualizamos el estado
        if ($request->ajax() && $request->has('status') && !$request->has('title')) {
            $task->update([
                'status' => $request->status
            ]);
            return response()->json(['success' => true, 'task' => $task]);
        }

        // Si es una edición completa desde el modal, solo Supervisors
        if (!auth()->user()->isSupervisor()) {
            abort(403, 'No tienes permiso para editar tareas.');
        }

        // Si es una edición completa desde el modal
        $request->validate([
            'title' => 'required|string|max:255',
            'priority' => 'required',
            'user_id' => 'required|exists:users,id',
        ]);

        $task->update([
            'title' => $request->title,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'user_id' => $request->user_id,
        ]);

        return redirect()->back()->with('success', 'Tarea actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if (!auth()->user()->isSupervisor()) {
            abort(403, 'No tienes permiso para eliminar tareas.');
        }

        $task->delete();
        return redirect()->back()->with('success', 'Tarea eliminada correctamente.');
    }
}
