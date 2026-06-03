@extends('layouts.public')

@section('content')

<section class="bg-success bg-opacity-25 py-5">

    <div class="container text-center">

        <h1>Historias de Vida</h1>

        <p>
            Rostros de esperanza.
        </p>

    </div>

</section>

<section class="container py-5">

    <div class="row g-4">

        @for($i=1;$i<=4;$i++)

        <div class="col-md-3">

            <div class="card shadow">

                <img
                    src="https://picsum.photos/400/250?random={{ $i }}"
                    class="card-img-top">

                <div class="card-body">

                    <h5>Adulto Mayor {{ $i }}</h5>

                    <p>
                        Historia inspiradora de superación.
                    </p>

                    <button class="btn btn-success">
                        Conocer Historia
                    </button>

                </div>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection