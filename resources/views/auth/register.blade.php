<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Huellitas</title>
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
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
     

    <!-- FORMULARIO DE REGISTRO -->
    <div class="auth-container glass">
<img src="{{ asset('images/logoHuellitas.png') }}" alt="Logo de Huellitas, una plataforma para la adopción responsable de perros">        <h1>Registrarse</h1>

        @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}" required>
    <input type="text" name="apellidos" placeholder="Apellidos" value="{{ old('apellidos') }}" required>
    <input type="text" name="numero_tel" placeholder="Teléfono" value="{{ old('numero_tel') }}" required>
    <input type="email" name="correo" placeholder="Correo" value="{{ old('correo') }}" required>
    <input type="password" name="contrasena" placeholder="Contraseña" required>
    <input type="password" name="contrasena_confirmation" placeholder="Confirmar Contraseña" required>

    <!-- Campo para la foto -->
    <label for="imagen">Subir foto de perfil:</label>
    <input type="file" name="imagen" accept="image/*">

    <button type="submit">Registrarse</button>
</form>

        <a href="{{ route('login') }}">¿Ya tienes cuenta? Inicia sesión</a>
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
</body>

</html>
