<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Libros</title>
</head>
<body>

    @extends('layouts.app')

    @section('content')

    <h1>Registrar libro</h1>

    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('libros.index') }}">
            <button class="btn btn-secondary mb-3"><i class="fa-solid fa-arrow-left"></i> Regresar a la consulta de libros</button>
        </a>
    </div>
    

    <form action="{{ route('libros.store') }}" method="POST">
        @csrf
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-book"></i></span>
            <input type="text" name="nombre" placeholder="Nombre del libro" class="form-control">
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-user"></i></span>
            <input type="text" name="autor" placeholder="Autor del libro" class="form-control">
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-pen"></i></i></span>
            <input type="text" name="editorial" placeholder="Editorial del libro" class="form-control">
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-dollar-sign"></i></span>
            <input type="number" name="precio" placeholder="Precio del libro" class="form-control">
        </div>
        <div >

        </div>
        <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
    </form>

    @endsection
</body>
</html>