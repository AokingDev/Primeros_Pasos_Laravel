@extends('layout')

@section('title', 'Detalle de Tarea')

@section('content')
    <div class="card">
        <div class="top-bar">
            <h1>{{ $task->title }}</h1>
            @if ($task->completed)
                <span class="badge badge-done">Completada</span>
            @else
                <span class="badge badge-pending">Pendiente</span>
            @endif
        </div>

        <p><strong>Descripción:</strong></p>
        <p>{{ $task->description ?: 'Sin descripción.' }}</p>

        <p><strong>Creada:</strong> {{ $task->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Última actualización:</strong> {{ $task->updated_at->format('d/m/Y H:i') }}</p>

        <div class="actions" style="margin-top:1.5rem;">
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Editar</a>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Volver</a>
            <form class="inline" action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('¿Eliminar esta tarea?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Eliminar</button>
            </form>
        </div>
    </div>
@endsection
