@extends('tareas.layout')

@section('content')
    <h1>Crear Nueva Tarea</h1>

    <form action="{{ route('tareas.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="titulo">Título *</label>
            <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}" required>
            @error('titulo')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción (opcional)</label>
            <textarea name="descripcion" id="descripcion">{{ old('descripcion') }}</textarea>
            @error('descripcion')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="estado">Estado *</label>
            <select name="estado" id="estado" required>
                <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="completada" {{ old('estado') == 'completada' ? 'selected' : '' }}>Completada</option>
            </select>
            @error('estado')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-success">Guardar Tarea</button>
            <a href="{{ route('tareas.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection
