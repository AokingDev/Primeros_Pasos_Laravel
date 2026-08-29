@extends('layout')

@section('title', 'Editar Tarea')

@section('content')
    <div class="card">
        <h1>Editar Tarea</h1>

        <form action="{{ route('tasks.update', $task) }}" method="POST" style="margin-top:1.5rem;">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="title">Título</label>
                <input type="text" id="title" name="title" value="{{ old('title', $task->title) }}" required>
            </div>

            <div class="field">
                <label for="description">Descripción</label>
                <textarea id="description" name="description" rows="4">{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="field">
                <label>
                    <input type="checkbox" name="completed" value="1" {{ old('completed', $task->completed) ? 'checked' : '' }}>
                    Completada
                </label>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
