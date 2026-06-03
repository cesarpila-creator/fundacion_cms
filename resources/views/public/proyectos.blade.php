@extends('layouts.public')

@section('content')

<section class="py-5 bg-success bg-opacity-25">

    <div class="container text-center">

        <h1>Nuestros Proyectos</h1>

        <p>
            Innovación que transforma realidades.
        </p>

    </div>

</section>

<section class="container py-5">

    <div class="row g-4">

        @for($i=1;$i<=8;$i++)

        <div class="col-md-3">

            <div class="card shadow h-100">

                <div class="card-body">

                    <h5>Proyecto {{ $i }}</h5>

                    <p>
                        Descripción del proyecto social.
                    </p>

                </div>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection