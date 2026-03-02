<header class="navbar navbar-expand-lg navbar-dark bg-dark py-2">
    <div class="container d-flex align-items-center">


        <a class="navbar-brand me-4" href="{{ route('index') }}">
            <img src="/Icons_images/T1_esports_logo.png" alt="Equipo LOL T1" width="100">
        </a>


        <ul class="navbar-nav me-auto d-flex flex-row">
            <li class="nav-item me-3"><a class="nav-link text-white" href="{{ route('index') }}">Inicio</a></li>
            <li class="nav-item me-3"><a class="nav-link text-white" href="{{ route('players.index') }}">Jugadores</a>
            </li>
            @if (Auth::check() && Auth::user()->rol === 'admin')
                <li class="nav-item me-3"><a class="nav-link text-white" href="{{ route('players.create') }}">Añadir
                        jugador</a></li>
            @endif
            <li class="nav-item me-3"><a class="nav-link text-white" href="{{ route('events.index') }}">Eventos</a></li>
            @if (Auth::check() && Auth::user()->rol === 'admin')
                <li class="nav-item me-3"><a class="nav-link text-white" href="{{ route('events.create') }}">Añadir
                        evento</a></li>
            @endif
            <li class="nav-item me-3"><a class="nav-link text-white" href="#">Tienda</a></li>
            <li class="nav-item me-3"><a class="nav-link text-white" href="{{ route('contact.send') }}">Contacto</a>
            </li>
            @if (Auth::check() && Auth::user()->rol === 'admin')
                <li class="nav-item me-3"><a class="nav-link text-white" href="{{ route('contact.messages') }}">Mensajes</a>
                </li>
            @endif
            <li class="nav-item me-3"><a class="nav-link text-white" href="{{ route('Ubication') }}">Dónde estamos</a>
            </li>

        </ul>

        <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="¿Qué quieres buscar?" aria-label="Buscar">
            <button class="btn btn-outline-light" type="submit">🔎</button>
        </form>

        @guest
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="btn btn-info fw-bold" href="{{ route('signup') }}">
                            Sign In
                        </a>
                    </li>

                    <li class="nav-item me-2">
                        <a class="btn btn-outline-info" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>
                </ul>
            </div>
        @endguest

        @auth
            <a class="btn btn-outline-info" href="{{ route('users.account') }}">Cuenta</a>
        @endauth
    </div>
</header>
