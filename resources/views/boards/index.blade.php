@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Mis Proyectos Kanban</h1>
            <p class="text-muted">Gestiona tus espacios de trabajo y tareas.</p>
        </div>
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoTablero">
            + Nuevo Proyecto
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row">
        @forelse($boards as $board)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            {{ strtoupper(substr($board->name, 0, 1)) }}
                        </div>
                        <h5 class="card-title mb-0 ms-3 font-weight-bold">{{ $board->name }}</h5>
                    </div>
                    <p class="card-text text-muted small">
                        {{ Str::limit($board->description, 100, '...') ?? 'Sin descripción disponible.' }}
                    </p>
                </div>
                <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center pb-3">
                    <span class="badge bg-light text-dark border">
                        {{ $board->tasks_count ?? 0 }} Tareas
                    </span>
                    <a href="{{ route('boards.show', $board) }}" class="btn btn-outline-primary btn-sm">
                        Abrir Tablero →
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://illustrations.popsy.co/gray/work-from-home.svg" alt="No hay tableros" style="width: 200px;" class="mb-3">
            <h4 class="text-muted">Aún no tienes proyectos creados</h4>
            <p>Comienza creando tu primer tablero para organizar tus actividades.</p>
        </div>
        @endforelse
    </div>
</div>

<div class="modal fade" id="modalNuevoTablero" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nuevo Proyecto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('boards.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Proyecto</label>
                        <input type="text" name="name" class="form-control" placeholder="Ej: Rediseño Web 2024" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción (Opcional)</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Breve explicación del objetivo..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Crear Tablero</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection