@unless (request()->routeIs('login') )



<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">

        {{-- LOGO / TÍTULO --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-heart-pulse-fill"></i> Veterinaria
        </a>

        {{-- BOTÓN MÓVIL --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- MENÚ --}}
        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                {{-- HOME --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                       <i class="bi bi-house-door-fill"></i> Inicio
                    </a>
                </li>

                {{-- USUARIOS --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('usuarios*') ? 'active' : '' }}"
                       href="{{ route('usuarios.index') }}">
                        <i class="bi bi-people-fill"></i> Usuarios
                    </a>
                </li>

                {{-- CLIENTES --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('clientes*') ? 'active' : '' }}"
                       href="#">
                        <i class="bi bi-person-badge-fill"></i> Clientes
                    </a>
                </li>

          
                {{-- CITAS --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('citas*') ? 'active' : '' }}"
                    href="{{ route('citas.index') }}">
                        <i class="bi bi-calendar-check-fill"></i> Citas
                    </a>
                </li>
                {{-- CONSULTAS --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('consultas*') ? 'active' : '' }}"
                       href="#">
                        <i class="bi bi-journal-medical"></i> Consultas
                    </a>
                </li>

                {{-- VACUNAS --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('vacunas*') ? 'active' : '' }}"
                       href="#">
                        <i class="bi bi-capsule-pill"></i> Vacunas
                    </a>
                </li>

            </ul>

            {{-- USUARIO + CERRAR SESIÓN --}}
            <ul class="navbar-nav ms-auto">

                @auth
                {{-- Nombre del usuario --}}
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()->name }}
                    </span>
                </li>

                {{-- Botón cerrar sesión (ELEGANTE) --}}
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-light btn-sm ms-3 px-3 py-1">
                            <i class="bi bi-box-arrow-right"></i> Salir
                        </button>
                    </form>
                </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>

@endunless