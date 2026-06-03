@extends('layouts.admin')

@section('content')

<h2>Nuevo Adulto Mayor</h2>

<form method="POST" action="{{ route('adultos-mayores.store') }}">

    @csrf

    <p>
        Nombre
        <br>
        <input type="text" name="nombre">
    </p>

    <p>
        Edad
        <br>
        <input type="number" name="edad">
    </p>

    <p>
        Ciudad
        <br>
        <input type="text" name="ciudad">
    </p>

    <p>
        Historia corta
        <br>
        <textarea name="historia_corta"></textarea>
    </p>

    <p>
        Fecha nacimiento
        <br>
        <input type="date" name="fecha_nacimiento">
    </p>

    <p>
        <label>
            <input type="checkbox" name="activo" checked>
            Activo
        </label>
    </p>

    <button type="submit">
        Guardar
    </button>

</form>

@endsection