@extends('layouts.public')

@section('content')

<section class="bg-success bg-opacity-25 py-5">

    <div class="container text-center">

        <h1>Donaciones y Aliados</h1>

        <p>
            Tu apoyo es la semilla del cambio.
        </p>

    </div>

</section>

<section class="container py-5">

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    Apadrina un adulto mayor
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    Donación General
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    Patrocinio Empresarial
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    Voluntariado
                </div>
            </div>
        </div>

    </div>

</section>

@endsection