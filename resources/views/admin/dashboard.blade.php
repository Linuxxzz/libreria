<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

    <h1>Bienvenido al Panel de Administración</h1>
    <p>Aquí puedes gestionar los libros de la librería.</p>

    <div class="d-flex justify-content-end">
        <a href="{{ route('libros.index') }}">
            <button class="btn btn-secondary">Volver a la lista de libros</button>
        </a>
    </div>

    @endsection
</body>
</html>