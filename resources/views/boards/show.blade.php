@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Encabezado -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 px-4 sm:px-0">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 leading-tight">
                    🚀 <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600">Tablero General</span>
                </h2>
                <p class="mt-1 text-sm text-gray-500">Gestiona tus tareas en tiempo real con este sistema Kanban</p>
            </div>
            @if(auth()->user()->isSupervisor())
            <button onclick="document.getElementById('modalNuevaTarea').classList.remove('hidden')" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-xl shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 transform hover:scale-105">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Nueva Tarea
            </button>
            @endif
        </div>

        <!-- Contadores -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8 px-4 sm:px-0">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 flex items-center">
                <div class="rounded-full bg-slate-100 p-3 mr-4">
                    <div class="w-2 h-2 rounded-full bg-slate-600"></div>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pendientes</p>
                    <p class="text-2xl font-bold text-gray-700" id="counter-todo-main">{{ $todo->count() }}</p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 flex items-center">
                <div class="rounded-full bg-blue-100 p-3 mr-4">
                    <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">En Curso</p>
                    <p class="text-2xl font-bold text-gray-700" id="counter-inProgress-main">{{ $inProgress->count() }}</p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-6 flex items-center">
                <div class="rounded-full bg-emerald-100 p-3 mr-4">
                    <div class="w-2 h-2 rounded-full bg-emerald-600"></div>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Finalizadas</p>
                    <p class="text-2xl font-bold text-gray-700" id="counter-done-main">{{ $done->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Columnas Kanban -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 px-4 sm:px-0 min-h-[600px]">
            <!-- Columna Pendiente -->
            <div class="flex flex-col">
                <div class="flex items-center justify-between mb-4 px-2">
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-slate-500 rounded-full mr-3 shadow-sm"></span>
                        <h3 class="text-lg font-bold text-gray-700 uppercase tracking-wide">Pendiente</h3>
                    </div>
                    <span class="bg-slate-100 text-slate-600 text-xs font-bold px-3 py-1 rounded-full border border-slate-200 shadow-sm" id="counter-todo-badge">{{ $todo->count() }}</span>
                </div>
                <div class="flex-1 bg-slate-50/50 rounded-2xl border-2 border-dashed border-slate-200 p-4 kanban-column transition-colors duration-200" data-status="Por Hacer" id="todo-column">
                    @foreach($todo as $task)
                        @include('boards.partials.card', ['task' => $task])
                    @endforeach
                </div>
            </div>

            <!-- Columna En Curso -->
            <div class="flex flex-col">
                <div class="flex items-center justify-between mb-4 px-2">
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-blue-500 rounded-full mr-3 shadow-sm"></span>
                        <h3 class="text-lg font-bold text-gray-700 uppercase tracking-wide">En Curso</h3>
                    </div>
                    <span class="bg-blue-100 text-blue-600 text-xs font-bold px-3 py-1 rounded-full border border-blue-200 shadow-sm" id="counter-inProgress-badge">{{ $inProgress->count() }}</span>
                </div>
                <div class="flex-1 bg-blue-50/40 rounded-2xl border-2 border-dashed border-blue-200 p-4 kanban-column transition-colors duration-200" data-status="En Progreso" id="inProgress-column">
                    @foreach($inProgress as $task)
                        @include('boards.partials.card', ['task' => $task])
                    @endforeach
                </div>
            </div>

            <!-- Columna Finalizado -->
            <div class="flex flex-col">
                <div class="flex items-center justify-between mb-4 px-2">
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-emerald-500 rounded-full mr-3 shadow-sm"></span>
                        <h3 class="text-lg font-bold text-gray-700 uppercase tracking-wide">Finalizado</h3>
                    </div>
                    <span class="bg-emerald-100 text-emerald-600 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200 shadow-sm" id="counter-done-badge">{{ $done->count() }}</span>
                </div>
                <div class="flex-1 bg-emerald-50/40 rounded-2xl border-2 border-dashed border-emerald-200 p-4 kanban-column transition-colors duration-200" data-status="Finalizado" id="done-column">
                    @foreach($done as $task)
                        @include('boards.partials.card', ['task' => $task])
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@include('boards.partials.modal_tarea')
@include('boards.partials.modal_edit_task')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    function confirmDelete(event) {
        event.preventDefault();
        const form = event.target.closest('form');
        
        Swal.fire({
            title: '¿Estás seguro?',
            text: "No podrás revertir esta acción",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5', // indigo-600
            cancelButtonColor: '#ef4444', // red-500
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            customClass: {
                popup: 'rounded-xl',
                confirmButton: 'rounded-lg px-4 py-2',
                cancelButton: 'rounded-lg px-4 py-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const columns = ['todo-column', 'inProgress-column', 'done-column'];
        
        columns.forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;

            new Sortable(el, {
                group: 'kanban',
                animation: 250,
                ghostClass: 'bg-indigo-50',
                chosenClass: 'scale-105',
                dragClass: 'opacity-50',
                emptyInsertThreshold: 50,
                onEnd: function (evt) {
                    const taskId = evt.item.getAttribute('data-id');
                    const newStatus = evt.to.getAttribute('data-status');
                    
                    if (evt.from !== evt.to) {
                        updateTaskStatus(taskId, newStatus);
                        updateCounters(evt.from.id, evt.to.id);
                    }
                }
            });
        });

        async function updateTaskStatus(taskId, status) {
            try {
                const response = await fetch(`/tasks/${taskId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ status: status })
                });

                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                console.log('Task updated:', data);
            } catch (error) {
                console.error('Error updating task:', error);
                // Aquí podrías recargar la página si falla para revertir el UI
                window.location.reload();
            }
        }

        function updateCounters(fromId, toId) {
            const map = {
                'todo-column': { main: 'counter-todo-main', badge: 'counter-todo-badge' },
                'inProgress-column': { main: 'counter-inProgress-main', badge: 'counter-inProgress-badge' },
                'done-column': { main: 'counter-done-main', badge: 'counter-done-badge' }
            };

            // Decrement old
            if (map[fromId]) {
                const mainEl = document.getElementById(map[fromId].main);
                const badgeEl = document.getElementById(map[fromId].badge);
                if (mainEl) mainEl.textContent = parseInt(mainEl.textContent) - 1;
                if (badgeEl) badgeEl.textContent = parseInt(badgeEl.textContent) - 1;
            }

            // Increment new
            if (map[toId]) {
                const mainEl = document.getElementById(map[toId].main);
                const badgeEl = document.getElementById(map[toId].badge);
                if (mainEl) mainEl.textContent = parseInt(mainEl.textContent) + 1;
                if (badgeEl) badgeEl.textContent = parseInt(badgeEl.textContent) + 1;
            }
        }

        window.openEditModal = function(task) {
            const form = document.getElementById('formEditarTarea');
            form.action = `/tasks/${task.id}`;
            
            document.getElementById('edit_title').value = task.title;
            // Configurar fecha correcta si existe
            if (task.due_date) {
                document.getElementById('edit_due_date').value = task.due_date;
            } else {
                document.getElementById('edit_due_date').value = '';
            }
            
            document.getElementById('edit_priority').value = task.priority;
            
            // Asignar el valor de user_id si existe
            if (task.user_id) {
                document.getElementById('edit_user_id').value = task.user_id;
            }

            document.getElementById('modalEditarTarea').classList.remove('hidden');
        };
    });
</script>
@endsection