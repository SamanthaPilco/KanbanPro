<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-4 cursor-grab active:cursor-grabbing hover:shadow-md transition-all duration-200 group" data-id="{{ $task->id }}">
    <div class="flex flex-col space-y-3">
        <div class="flex justify-between items-start">
            <h4 class="text-sm font-bold text-gray-800 leading-tight group-hover:text-indigo-600 transition-colors">{{ $task->title }}</h4>
            <div class="flex-shrink-0 ml-2">
                @php
                    $priorityColors = [
                        'Alta' => 'bg-rose-100 text-rose-700 border-rose-200',
                        'Media' => 'bg-amber-100 text-amber-700 border-amber-200',
                        'Baja' => 'bg-emerald-100 text-emerald-700 border-emerald-200'
                    ];
                    $badgeClass = $priorityColors[$task->priority] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                @endphp
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $badgeClass }}">
                    {{ $task->priority }}
                </span>
            </div>
        </div>

        <div class="flex items-center text-xs text-gray-500">
            <div class="bg-indigo-50 rounded-full p-1 mr-2">
                <svg class="h-3 w-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <span class="font-medium truncate">{{ $task->assignedUser->name }}</span>
        </div>

        @if($task->due_date)
        <div class="flex items-center justify-between mt-2">
            <div class="flex items-center text-[10px] text-gray-400">
                <svg class="h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ \Carbon\Carbon::parse($task->due_date)->format('d M') }}</span>
            </div>
            
            @if(auth()->user()->isSupervisor())
            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button onclick="openEditModal({{ json_encode($task) }})" class="text-gray-400 hover:text-blue-500 transition-colors" title="Editar">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </button>
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirmDelete(event)" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors" title="Eliminar">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
            @endif
        </div>
        @else
        <div class="flex justify-end mt-2 opacity-0 group-hover:opacity-100 transition-opacity">
            <button onclick="openEditModal({{ json_encode($task) }})" class="text-gray-400 hover:text-blue-500 transition-colors mr-2" title="Editar">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </button>
            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta tarea?');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors" title="Eliminar">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>
        </div>
        @endif
    </div>
</div>