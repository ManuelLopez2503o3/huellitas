<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Mascota - Huellitas</title>
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
</head>

<body>
    <!-- Fondo animado -->
    <div class="bg-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- HEADER -->
    <header>
        <div class="container">
            <nav class="glass">
                <div class="logo" onclick="showPage('home')">
                    <div class="logo-icon">
                        <img src="images/LogoHuellitas.jpg" alt="Logo">
                    </div>
                    <span> </span>
                </div>
                <div class="nav-links">
                    <a href="{{ route('home') }}" class="active">Inicio</a>
                    <a href="{{ route('sobreNosotros') }}">Sobre Nosotros</a>
                    <a href="{{ route('adoptar') }}">Adoptar</a>

                    @auth('usuario')
                    <form action="{{ route('adoptar') }}" method="GET" style="display:inline;">
                        <select name="filtro" onchange="this.form.submit()" class="cta-button">
                            <option value="">Filtrar por tamano</option>
                            <option value="pequeno">Perros pequeños</option>
                            <option value="mediano">Perros medianos</option>
                            <option value="grande">Perros grandes</option>
                        </select>
                    </form>
                    @endauth

                    @guest('usuario')
                    <a href="{{ route('login') }}" class="cta-button">Iniciar Sesión</a>
                    @endguest

                    @auth('usuario')
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="cta-button">Cerrar Sesión</button>
                    </form>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <!-- FORMULARIO PARA AGREGAR MASCOTA -->
    <div class="auth-container glass">
        <h1>Agregar una Nueva Mascota</h1>

        @if ($errors->any())
        <div class="error-message">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('mascotas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="nombre" placeholder="Nombre de la mascota" value="{{ old('nombre') }}" required>
            <textarea name="descripcion" placeholder="Descripción de la mascota" required>{{ old('descripcion') }}</textarea>
            <input type="file" name="imagen" required>
            <select name="tamano" required>
                <option value="">Selecciona el tamano</option>
                <option value="pequeño" {{ old('tamano') == 'pequeño' ? 'selected' : '' }}>Pequeño</option>
                <option value="mediano" {{ old('tamano') == 'mediano' ? 'selected' : '' }}>Mediano</option>
                <option value="grande" {{ old('tamano') == 'grande' ? 'selected' : '' }}>Grande</option>
            </select>
            <button type="submit">Agregar Mascota</button>
        </form>
    </div>

    <!-- FOOTER -->
    <div id="footer">
        <div class="container">
            <footer class="glass">
                <div class="footer-content">
                    <div class="footer-links">
                        <a href="#" onclick="showPage('about')">Sobre Nosotros</a>
                        <a href="#">Política de Privacidad</a>
                        <a href="#">Términos de Servicio</a>
                        <a href="#">Mapa del Sitio</a>
                        <a href="#" onclick="showPage('contact')">Contacto</a>
                    </div>
                    <div class="copyright">
                        &copy; 2025 Huellitas. Todos los derechos reservados.
                    </div>
                </div>
            </footer>
        </div>
    </div>
</body>

</html>
