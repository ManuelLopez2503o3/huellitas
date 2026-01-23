 <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Adopción - Huellitas</title>
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/FormAdoptar.css') }}">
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

    <!-- FORMULARIO DE ADOPCIÓN -->
    <div class="adoptar-container">
        <h1>Formulario de Adopción</h1>

        <!-- Mensaje de éxito -->
        @if(session('success'))
            <div class="success-message" style="color: green; font-weight: bold; padding: 10px; background-color: #e0ffe0; border: 1px solid green; border-radius: 5px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('formadoptar.submit') }}" method="POST">
            @csrf

            <!-- Mascota seleccionada -->
            @if($mascotaSeleccionada)
                <input type="hidden" name="mascota_id" value="{{ $mascotaSeleccionada->id }}">
                <p>Adoptando a: <strong>{{ $mascotaSeleccionada->nombre }}</strong></p>
                <p><strong>Descripción:</strong> {{ $mascotaSeleccionada->descripcion }}</p>
                <p><strong>Tamaño:</strong> {{ $mascotaSeleccionada->tamano }}</p>
                <p><strong>Publicado por:</strong> {{ $mascotaSeleccionada->usuario->nombre }} {{ $mascotaSeleccionada->usuario->apellidos }}</p>
            @endif

            <!-- Formulario del adoptante -->
            <textarea name="motivo_adopcion" placeholder="Motivo de la adopción" required>{{ old('motivo_adopcion') }}</textarea>

            <select name="experiencia_mascotas" required>
                <option value="">¿Tienes experiencia con mascotas?</option>
                <option value="Sí" {{ old('experiencia_mascotas') == 'Sí' ? 'selected' : '' }}>Sí</option>
                <option value="No" {{ old('experiencia_mascotas') == 'No' ? 'selected' : '' }}>No</option>
            </select>

            <textarea name="espacio_hogar" placeholder="Espacio en tu hogar" required>{{ old('espacio_hogar') }}</textarea>
            <textarea name="cuidado_perro" placeholder="Plan de cuidado" required>{{ old('cuidado_perro') }}</textarea>
            <textarea name="condiciones_especiales" placeholder="Condiciones especiales">{{ old('condiciones_especiales') }}</textarea>

            <label>
                <input type="checkbox" name="aceptar_terminos" required> Acepto los términos y condiciones
            </label>

            <button type="submit">Enviar solicitud</button>
        </form>
    </div>

    <!-- Footer -->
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
