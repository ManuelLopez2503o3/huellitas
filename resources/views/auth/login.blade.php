<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Huellitas</title>
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
    <link rel="stylesheet" href="{{ asset('css/IniciarSesion.css') }}">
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
      <!-- HEADER -->
     

    <!-- FORMULARIO DE INICIO DE SESIÓN -->
    <div class="auth-container glass">
        <img src="{{ asset('images/LogoHuellitas.jpg') }}" alt="Logo Huellitas">
        <h1>Iniciar Sesión</h1>

        @if ($errors->any())
            <div class="error-message">
                <ul style="margin:0; padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <input type="email" name="correo" placeholder="Correo electrónico" value="{{ old('correo') }}" required>
            <input type="password" name="contrasena" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>

        <a href="{{ route('register') }}">¿No tienes cuenta? Regístrate</a>
    </div>

  <!-- SINGLE FOOTER -->
    <div id="footer">
    <div class="container">
        <footer class="glass">
            <div class="footer-content">
                <div class="footer-links">
                    <a href="#about-us" onclick="showPage('about')">Sobre Nosotros</a>
                    <a href="#privacy-policy">Política de Privacidad</a>
                    <a href="#terms-of-service">Términos de Servicio</a>
                    <a href="#xml-sitemap">Mapa del Sitio</a>
                    <a href="#contact" onclick="showPage('contact')">Contacto</a>
                </div>
                <div class="copyright">
                    &copy; 2025 Huellitas. Todos los derechos reservados. Desarrollado con tecnologías web modernas. 
                    Diseño proporcionado por <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a>
                </div>
            </div>
        </footer>
    </div>
</div>

</html>
