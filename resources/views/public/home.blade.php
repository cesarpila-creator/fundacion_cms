@extends('layouts.public')

@section('content')

<section class="hero bg-success text-white">

    <div class="container py-5">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h1 class="display-4 fw-bold">
                    Crece una Esperanza
                </h1>

                <p class="lead">
                    Trabajamos por el bienestar, la inclusión
                    y la calidad de vida de nuestros adultos mayores.
                </p>

                <a href="#ecosistema"
                   class="btn btn-light btn-lg">
                    Conoce Más
                </a>

            </div>

            <div class="col-lg-6">

                <img
                    src="https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2"
                    class="img-fluid rounded shadow"
                    alt="Adultos mayores">

            </div>

        </div>

    </div>

</section>

<section id="ecosistema" class="py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            Ecosistema de Sostenibilidad
        </h2>

        <div class="row">

            <div class="col-md-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <h5>Salud</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <h5>Educación</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <h5>Recreación</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <h5>Inclusión Social</h5>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

<section class="bg-light py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            Nuestros Aliados
        </h2>

        <div class="row text-center">

            <div class="col-md-3">
                <div class="card p-4">
                    Aliado 1
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-4">
                    Aliado 2
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-4">
                    Aliado 3
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-4">
                    Aliado 4
                </div>
            </div>

        </div>

    </div>

</section>

<section class="py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            Contáctanos
        </h2>

        <div class="row">

            <div class="col-md-6">

                <form>

                    <input class="form-control mb-3"
                           placeholder="Nombre">

                    <input class="form-control mb-3"
                           placeholder="Correo">

                    <textarea class="form-control mb-3"
                              rows="4"
                              placeholder="Mensaje"></textarea>

                    <button class="btn btn-success">
                        Enviar
                    </button>

                </form>

            </div>

            <div class="col-md-6">

                <iframe
                    src="https://maps.google.com/maps?q=sampues%20sucre&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    width="100%"
                    height="350">
                </iframe>

            </div>

        </div>

    </div>

</section>

@endsection