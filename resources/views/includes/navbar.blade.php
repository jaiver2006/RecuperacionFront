<nav class="navbar navbar-expand-lg navbar-light" style="background-color: white; border-bottom: 4px solid #28a745;">
    <div class="container">
        <a class="navbar-brand" href="{{ route('usuarios.index') }}">Biblioteca</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('usuarios.index') }}">usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('libros.index') }}">libros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('ejemplares.index') }}">ejemplares</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('ejemplar-usuarios.index') }}">ejemplar usuario</a>
                </li>
            </ul>

        </div>
    </div>
</nav>
