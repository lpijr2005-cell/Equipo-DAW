@extends('layout.layout')

@section('title', 'Inicio')

@section('content')
    <div class="container-fluid py-5 bg-dark text-white">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="/Index_images/ZOFGK.jpg" alt="Equipo LOL T1" class="img-fluid rounded shadow"
                        style="max-width: 100%; height: auto;">
                </div>


                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-light mb-3">ZOFGK dice adiós</h1>
                    <div class="p-4 bg-secondary rounded shadow-sm text-white">
                        <p>Tras una preciosa temporada 20-0 en la LCK y victoria en los Worlds de 2024, el legendario
                            quinteto que consiguió lo imposible dice adios a sus fans de la manera más triste. Con la marcha
                            del toplaner Zeus se pone fin a una etapa que todos hemos disfrutado a lo largo de estos años.
                            Viendo la evolución de lo que eran 4 rookies y Faker, a una plantilla que pasará a la historia
                            como ZOFGK (Zeus, Oner, Faker, Gumayusi y Keria) </p>
                    </div>
                </div>
            </div>

            <div class="row align-items-center">

                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-light mb-3">Bienvenido Doran</h1>
                    <div class="p-4 bg-secondary rounded shadow-sm text-white">
                        <p>A la plantilla se incorpora Doran, un toplaner local que viene pisando fuerte desde que entro a
                            la LCK. El toplaner surcoreano ya encaja muy bien con la plantilla titular, los analistas lo
                            colocan como un prodigio digno de sustituir a Zeus tras su salida, viendo a futuro para ganar la
                            LCK, el MSI y el Mundial en un mismo año, algo que ningun equipo a logrado en la historia.</p>

                    </div>
                </div>
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="/Index_images/welcomeDoran.jpg" alt="Welcome Doran" class="img-fluid rounded shadow"
                        style="max-width: 100%; height: auto;">
                </div>
            </div>
        </div>
    </div>
@endsection
