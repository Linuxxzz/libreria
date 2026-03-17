<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

    <h1>Editar Libro: {{ $libro->nombre }}</h1>

    <form action="{{ route('libros.update', $libro) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $libro->nombre }}">
        </div>

        <div class="mb-3">
            <label for="autor" class="form-label">Autor</label>
            <input type="text" class="form-control" id="autor" name="autor" value="{{ $libro->autor }}">
        </div>

        <div class="mb-3">
            <label for="editorial" class="form-label">Editorial</label>
            <input type="text" class="form-control" id="editorial" name="editorial" value="{{ $libro->editorial }}">
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="{{ $libro->precio }}">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>

    </form>

    <div class="d-flex justify-content-end">
        <a href="{{ route('libros.index') }}">
            <button class="btn btn-secondary">Volver a la lista de libros</button>
        </a>
    </div>

    @endsection
</body>
</html>