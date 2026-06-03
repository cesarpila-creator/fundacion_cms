@extends('layouts.admin')

@section('content')

<h2>Adultos Mayores</h2>

<a href="{{ route('adultos-mayores.create') }}">
    Nuevo Adulto Mayor
</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Ciudad</th>
            <th>Activo</th>
        </tr>
    </thead>

    <tbody>
        @forelse($adultos as $adulto)
            <tr>
                <td>{{ $adulto->id }}</td>
                <td>{{ $adulto->nombre }}</td>
                <td>{{ $adulto->edad }}</td>
                <td>{{ $adulto->ciudad }}</td>
                <td>
                    {{ $adulto->activo ? 'Sí' : 'No' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">
                    No hay registros
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection