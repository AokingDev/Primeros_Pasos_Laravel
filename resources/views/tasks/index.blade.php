@extends('layout')

@section('title', 'Lista de Tareas')

@section('content')
    <div class="card">
        <div class="top-bar">
            <h1>Mis Tareas</h1>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Nueva tarea</a>
        </div>

        @if ($tasks->isEmpty())
            <p>No hay tareas registradas todavía.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>
                                @if ($task->completed)
                                    <span class="badge badge-done">Completada</span>
                                @else
                                    <span class="badge badge-pending">Pendiente</span>
                                @endif
                            </td>
                            <td class="actions">
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-secondary">Ver</a>
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Editar</a>
                                <form class="inline" action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('¿Eliminar esta tarea?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
