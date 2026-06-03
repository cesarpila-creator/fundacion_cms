<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FUNCRESCOLOMBIA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold text-success" href="/">
            FUNCRESCOLOMBIA
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/quienes-somos">
                        Quiénes Somos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/proyectos">
                        Proyectos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/donaciones">
                        Donaciones
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/eventos">
                        Eventos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/historias">
                        Historias
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

@yield('content')

<footer class="bg-dark text-white mt-5">

    <div class="container py-5">

        <div class="row">

            <div class="col-md-6">
                <h4>FUNCRESCOLOMBIA</h4>
                <p>
                    Fundación comprometida con el bienestar
                    y la dignificación del adulto mayor.
                </p>
            </div>

            <div class="col-md-6 text-md-end">
                <p>Contacto: contacto@funcrescolombia.org</p>
                <p>Tel: +57 300 000 0000</p>
            </div>

        </div>

    </div>

</footer>

</body>
</html>