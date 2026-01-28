@extends('layouts.app')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 px-4 sm:px-0">
            <div>
                <h2 class="text-4xl font-extrabold text-gray-900 tracking-tight">
                    📊 <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600">Panel de Reportes</span>
                </h2>
                <p class="mt-2 text-lg text-gray-500">Visualiza el rendimiento y progreso de tu equipo en tiempo real.</p>
            </div>
            <div class="mt-4 md:mt-0">
                <span class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-full shadow-sm text-indigo-700 bg-indigo-100 italic">
                    {{ now()->format('d M, Y') }}
                </span>
            </div>
        </div>

        <!-- Progress Overview -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden mb-10 border border-gray-100">
            <div class="p-8 md:p-12 flex flex-col md:flex-row items-center justify-between bg-gradient-to-br from-indigo-900 to-purple-900">
                <div class="text-center md:text-left mb-8 md:mb-0">
                    <h3 class="text-2xl font-bold text-white mb-2">Progreso General del Proyecto</h3>
                    <p class="text-indigo-200 text-sm">Basado en tareas finalizadas vs total de tareas</p>
                </div>
                <div class="relative inline-flex items-center justify-center">
                    <svg class="w-32 h-32 transform -rotate-90">
                        <circle class="text-indigo-800" stroke-width="8" stroke="currentColor" fill="transparent" r="58" cx="64" cy="64"/>
                        <circle class="text-white transition-all duration-1000 ease-out" 
                                stroke-width="8" 
                                stroke-dasharray="{{ (2 * pi() * 58) }}" 
                                stroke-dashoffset="{{ (2 * pi() * 58) * (1 - $progress / 100) }}" 
                                stroke-linecap="round" 
                                stroke="currentColor" 
                                fill="transparent" r="58" cx="64" cy="64"/>
                    </svg>
                    <span class="absolute text-2xl font-black text-white">{{ $progress }}%</span>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-gray-100">
                <div class="p-8 text-center">
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Tareas Totales</p>
                    <p class="text-4xl font-black text-gray-900">{{ $totalTasks }}</p>
                </div>
                <div class="p-8 text-center">
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Finalizadas</p>
                    <p class="text-4xl font-black text-emerald-600">{{ $stats['done'] }}</p>
                </div>
                <div class="p-8 text-center">
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Pendientes</p>
                    <p class="text-4xl font-black text-amber-500">{{ $stats['todo'] + $stats['in_progress'] }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 px-4 sm:px-0 mb-10">
            <!-- Distribution by Status -->
            <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-xl font-bold text-gray-800">Distribución por Estado</h4>
                    <svg class="h-6 w-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                </div>
                <div class="h-64 relative">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            <!-- Distribution by Priority -->
            <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-xl font-bold text-gray-800">Carga por Prioridad</h4>
                    <svg class="h-6 w-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div class="h-64 relative">
                    <canvas id="priorityChart"></canvas>
                </div>
            </div>
        </div>

        <!-- User Workload -->
        <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100 px-4 sm:px-0 mx-4 sm:mx-0">
            <h4 class="text-xl font-bold text-gray-800 mb-8 px-4">Carga de Trabajo del Equipo</h4>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest rounded-tl-xl">Colaborador</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest">Tareas Asignadas</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest rounded-tr-xl text-right">Impacto</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($usersWithTaskCount as $user)
                        <tr class="hover:bg-indigo-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-bold uppercase">
                                        {{ substr($user->name, 0, 2) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-gray-900">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 text-sm font-bold text-indigo-700 bg-indigo-50 rounded-full">
                                    {{ $user->tasks_count }} tareas
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="w-48 ml-auto bg-gray-200 rounded-full h-2">
                                    <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $totalTasks > 0 ? ($user->tasks_count / $totalTasks) * 100 : 0 }}%"></div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pendiente', 'En Curso', 'Finalizado'],
                datasets: [{
                    data: [{{ $stats['todo'] }}, {{ $stats['in_progress'] }}, {{ $stats['done'] }}],
                    backgroundColor: ['#64748b', '#3b82f6', '#10b981'],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });

        // Priority Chart
        const priorityCtx = document.getElementById('priorityChart').getContext('2d');
        new Chart(priorityCtx, {
            type: 'bar',
            data: {
                labels: ['Alta', 'Media', 'Baja'],
                datasets: [{
                    label: 'Tareas',
                    data: [{{ $priorityStats['high'] }}, {{ $priorityStats['medium'] }}, {{ $priorityStats['low'] }}],
                    backgroundColor: ['#f43f5e', '#f59e0b', '#10b981'],
                    borderRadius: 12,
                    barThickness: 40
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>
@endsection
