<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Libros</title>
</head>
<body>

    @extends('layouts.app')
    @section('content')

    <h1>Consulta de Libros</h1>

    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('libros.create') }}">
            <button class="btn btn-success mb-3"><i class="fa-solid fa-plus"></i> Registrar nuevo libro</button>
        </a>
        <form action="{{ route('cerrar') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger mb-3"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</button>
        </form>
        @if(auth()->user()->is_admin)
            <a href="{{ route('admin-dashboard') }}" class="btn btn-secondary mb-3">
                Panel Admin
            </a>
        @endif
    </div>

    @include('partials.alerts')

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Autor</th>
                <th>Editorial</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($libros as $libro)
                <tr>
                    <td>{{ $libro->id }}</td>
                    <td>{{ $libro->nombre }}</td>
                    <td>{{ $libro->autor }}</td>
                    <td>{{ $libro->editorial }}</td>
                    <td>{{ $libro->precio }}</td>
                    <td>
                        <a href="{{ route('libros.edit', $libro) }}">
                            <button class="btn btn-warning"><i class="fa-solid fa-pen-to-square"></i> </button>
                        </a>
                        <form action="{{ route('libros.destroy', $libro) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este libro?')"><i class="fa-solid fa-trash"></i> </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @endsection
</body>
</html>