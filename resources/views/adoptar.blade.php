<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoptar - Huellitas</title>
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">

    <style>
        .catalogo-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .filtros-box {
            margin: 30px auto 20px auto;
            padding: 20px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .filtros-titulo {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 16px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
        }

        .filtros-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 14px;
        }

        .filtro-input,
        .filtro-select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.88);
            color: #1f2937;
            outline: none;
            font-size: 15px;
        }

        .filtro-btn {
            padding: 12px 16px;
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: 0.25s ease;
        }

        .filtro-btn:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        .filtros-acciones {
            margin-top: 14px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        .resultado-filtro {
            color: #fff;
            font-weight: 600;
            margin: 0;
        }

        .adoptar-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            padding: 10px 0 30px 0;
        }

        .card-mascota {
            border-radius: 20px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.14);
            display: flex;
            flex-direction: column;
            min-height: 100%;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card-mascota:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.2);
        }

        .card-mascota img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            display: block;
        }

        .card-body-mascota {
            padding: 16px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card-mascota h3 {
            font-size: 1.35rem;
            color: #fff;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.35);
        }

        .card-mascota p {
            font-size: 0.97rem;
            margin: 0 0 8px 0;
            color: #f3f4f6;
            line-height: 1.5;
            white-space: normal;
            word-break: normal;
            overflow-wrap: break-word;
        }

        .card-mascota strong {
            color: #ffffff;
        }

        .publicado-por {
            font-style: italic;
            color: #e5e7eb;
        }

        .ubicacion-texto {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 10px 12px;
            margin-top: 4px;
        }

        .acciones-card {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding-top: 10px;
        }

        .cta-button,
        .btn-glass-info {
            display: block;
            width: 100%;
            margin: 0;
            padding: 11px 14px;
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
            text-align: center;
            text-decoration: none;
        }

        .cta-button:hover,
        .btn-glass-info:hover {
            background-color: rgba(255, 255, 255, 0.42);
        }

        #candado {
            text-align: center;
            padding: 12px;
            background-color: rgba(255, 0, 0, 0.1);
            border-radius: 10px;
        }

        #candado img {
            width: 32px;
            margin-bottom: 10px;
        }

        .map-container {
            display: none;
            position: relative;
            width: 100%;
            max-width: 1100px;
            height: 360px;
            margin: 10px auto 30px auto;
            border-radius: 18px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.12);
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            overflow: hidden;
        }

        #mapaUbicacion {
            width: 100%;
            height: 100%;
        }

        .btn-close-map {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 5;
            background-color: rgba(255, 255, 255, 0.85);
            color: #000;
            border: none;
            border-radius: 50%;
            font-size: 18px;
            width: 38px;
            height: 38px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .mensaje-vacio {
            text-align: center;
            color: white;
            margin-top: 20px;
            font-size: 1.05rem;
            font-weight: 600;
            display: none;
        }

        .sin-mascotas {
            text-align: center;
            color: white;
            margin-top: 20px;
            font-size: 1.05rem;
            font-weight: 600;
        }

        .nav-link-select {
            padding: 10px;
            background: rgba(255, 255, 255, 0.3);
            color: #ffffff;
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .nav-link-select:hover {
            background-color: rgba(255, 255, 255, 0.5);
        }

        @media (max-width: 1100px) {
            .adoptar-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filtros-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .adoptar-cards {
                grid-template-columns: 1fr;
            }

            .filtros-grid {
                grid-template-columns: 1fr;
            }

            .catalogo-container {
                padding: 14px;
            }

            .map-container {
                height: 300px;
            }

            .nav-links {
                flex-direction: column;
                text-align: center;
            }

            .nav-link {
                margin-bottom: 10px;
            }

            .nav-link-select {
                font-size: 14px;
                padding: 8px;
            }
        }
    </style>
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

    <header>
        <div class="container">
            <nav class="glass">
                <div class="logo" onclick="showPage('home')">
                    <div class="logo-icon">
                        <img src="{{ asset('images/logoHuellitas.png') }}" alt="Logo de Huellitas, una plataforma para la adopción responsable de perros">
                    </div>
                    <span></span>
                </div>

                <div class="nav-links">
                    <a href="{{ route('home') }}" class="nav-link">Inicio</a>
                    <a href="{{ route('sobreNosotros') }}" class="nav-link">Sobre Nosotros</a>
                    <a href="{{ route('adoptar') }}" class="nav-link">Adoptar</a>
                    <a href="{{ route('contenidoEducativo') }}" class="nav-link">Contenido Educativo</a>

                    @guest('usuario')
                        <a href="{{ route('login') }}" class="nav-link">Iniciar Sesión</a>
                    @endguest

                    @auth('usuario')
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="nav-link-btn">Cerrar Sesión</button>
                        </form>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <div class="catalogo-container">
        <!-- FILTROS -->
        <div class="filtros-box">
            <h2 class="filtros-titulo">Buscar mascota</h2>

            <div class="filtros-grid">
                <input
                    type="text"
                    id="busquedaMascota"
                    class="filtro-input"
                    placeholder="Buscar por nombre, descripción, dirección o publicador"
                >

                <select id="filtroTamano" class="filtro-select">
                    <option value="">Todos los tamaños</option>
                    <option value="pequeno">Pequeño</option>
                    <option value="mediano">Mediano</option>
                    <option value="grande">Grande</option>
                </select>

                <select id="filtroUbicacion" class="filtro-select">
                    <option value="">Todas las mascotas</option>
                    <option value="con-ubicacion">Solo con ubicación</option>
                    <option value="sin-ubicacion">Solo sin ubicación</option>
                </select>

                <button type="button" id="limpiarFiltros" class="filtro-btn">Limpiar filtros</button>
            </div>

            <div class="filtros-acciones">
                <p class="resultado-filtro">
                    Resultados encontrados: <span id="contadorResultados">{{ $mascotas->count() }}</span>
                </p>
            </div>
        </div>

        <!-- MAPA -->
        <div id="mapContainer" class="map-container">
            <button class="btn-close-map" onclick="closeMap()">×</button>
            <div id="mapaUbicacion"></div>
        </div>

        <!-- CATÁLOGO -->
        <div class="adoptar-cards" id="contenedorMascotas">
            @foreach ($mascotas as $mascota)
                @php
                    $tamanoNormalizado = strtolower(str_replace(['ñ', 'á', 'é', 'í', 'ó', 'ú'], ['n', 'a', 'e', 'i', 'o', 'u'], $mascota->tamano ?? ''));
                    $publicador = $mascota->usuario ? ($mascota->usuario->nombre . ' ' . ($mascota->usuario->apellidos ?? '')) : 'Usuario desconocido';
                    $direccionMascota = $mascota->direccion ?? 'Ubicación no disponible';
                @endphp

                <div
                    class="card-mascota mascota-item"
                    data-nombre="{{ strtolower($mascota->nombre ?? '') }}"
                    data-descripcion="{{ strtolower($mascota->descripcion ?? '') }}"
                    data-tamano="{{ $tamanoNormalizado }}"
                    data-direccion="{{ strtolower($direccionMascota) }}"
                    data-publicador="{{ strtolower($publicador) }}"
                    data-con-ubicacion="{{ ($mascota->lat && $mascota->lng) ? 'si' : 'no' }}"
                >
                    <img
                        src="{{ $mascota->imagen ?? asset('images/default-dog.jpg') }}"
                        alt="{{ $mascota->nombre }}"
                    >

                    <div class="card-body-mascota">
                        <h3>{{ $mascota->nombre }}</h3>

                        <p>{{ $mascota->descripcion }}</p>
                        <p><strong>Tamaño:</strong> {{ ucfirst($mascota->tamano) }}</p>

                        @if ($mascota->usuario)
                            <p class="publicado-por"><em>Publicado por: {{ $mascota->usuario->nombre }} {{ $mascota->usuario->apellidos }}</em></p>
                        @else
                            <p class="publicado-por"><em>Publicado por: Usuario desconocido</em></p>
                        @endif

                        <p class="ubicacion-texto">
                            <strong>Ubicación:</strong>
                            {{ $direccionMascota }}
                        </p>

                        <div class="acciones-card">
                            @guest('usuario')
                                <div id="candado">
                                    <img src="{{ asset('images/candado.png') }}" alt="Candado" />
                                    <p>Para adoptar, debes iniciar sesión.</p>
                                </div>
                            @endguest

                            @auth('usuario')
                                <form action="{{ route('formadoptar') }}" method="GET">
                                    <input type="hidden" name="mascota_id" value="{{ $mascota->id }}">
                                    <button type="submit" class="cta-button">Adoptar</button>
                                </form>
                            @endauth

                            @if($mascota->lat && $mascota->lng)
                                <button
                                    class="btn-glass-info"
                                    onclick="showLocation(
                                        {{ $mascota->lat }},
                                        {{ $mascota->lng }},
                                        @js($mascota->nombre),
                                        @js($direccionMascota),
                                        @js($mascota->tamano)
                                    )"
                                >
                                    Ver Ubicación
                                </button>
                            @else
                                <p><em>Ubicación no disponible</em></p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($mascotas->isEmpty())
            <p class="sin-mascotas">No hay mascotas registradas aún 🐶</p>
        @endif

        <p id="mensajeSinResultados" class="mensaje-vacio">
            No se encontraron mascotas con esos filtros.
        </p>
    </div>

    <script>
        let mapaUbicacion = null;
        let marcadorUbicacion = null;
        let infoWindowUbicacion = null;

        function showLocation(lat, lng, nombre = 'Mascota', direccion = 'Ubicación disponible', tamano = 'No especificado') {
            const mapContainer = document.getElementById("mapContainer");
            mapContainer.style.display = "block";

            const posicion = { lat: parseFloat(lat), lng: parseFloat(lng) };

            mapaUbicacion = new google.maps.Map(document.getElementById('mapaUbicacion'), {
                center: posicion,
                zoom: 15
            });

            marcadorUbicacion = new google.maps.Marker({
                map: mapaUbicacion,
                position: posicion,
                title: nombre
            });

            const contenido = `
                <div style="max-width:240px; color:#111827;">
                    <h6 style="margin:0 0 8px 0; font-weight:700;">${nombre}</h6>
                    <p style="margin:0 0 6px 0;"><strong>Tamaño:</strong> ${tamano}</p>
                    <p style="margin:0;"><strong>Dirección:</strong> ${direccion}</p>
                </div>
            `;

            infoWindowUbicacion = new google.maps.InfoWindow({
                content: contenido
            });

            infoWindowUbicacion.open(mapaUbicacion, marcadorUbicacion);

            mapContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function closeMap() {
            document.getElementById("mapContainer").style.display = "none";
        }

        function normalizarTexto(texto) {
            return (texto || '')
                .toString()
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '');
        }

        function aplicarFiltros() {
            const textoBusqueda = normalizarTexto(document.getElementById('busquedaMascota').value);
            const filtroTamano = normalizarTexto(document.getElementById('filtroTamano').value);
            const filtroUbicacion = normalizarTexto(document.getElementById('filtroUbicacion').value);

            const cards = document.querySelectorAll('.mascota-item');
            let visibles = 0;

            cards.forEach(card => {
                const nombre = normalizarTexto(card.dataset.nombre);
                const descripcion = normalizarTexto(card.dataset.descripcion);
                const tamano = normalizarTexto(card.dataset.tamano);
                const direccion = normalizarTexto(card.dataset.direccion);
                const publicador = normalizarTexto(card.dataset.publicador);
                const conUbicacion = normalizarTexto(card.dataset.conUbicacion);

                const coincideTexto =
                    !textoBusqueda ||
                    nombre.includes(textoBusqueda) ||
                    descripcion.includes(textoBusqueda) ||
                    tamano.includes(textoBusqueda) ||
                    direccion.includes(textoBusqueda) ||
                    publicador.includes(textoBusqueda);

                const coincideTamano =
                    !filtroTamano ||
                    tamano === filtroTamano;

                const coincideUbicacion =
                    !filtroUbicacion ||
                    (filtroUbicacion === 'con-ubicacion' && conUbicacion === 'si') ||
                    (filtroUbicacion === 'sin-ubicacion' && conUbicacion === 'no');

                if (coincideTexto && coincideTamano && coincideUbicacion) {
                    card.style.display = 'flex';
                    visibles++;
                } else {
                    card.style.display = 'none';
                }
            });

            document.getElementById('contadorResultados').textContent = visibles;
            document.getElementById('mensajeSinResultados').style.display = visibles === 0 ? 'block' : 'none';
        }

        function limpiarFiltros() {
            document.getElementById('busquedaMascota').value = '';
            document.getElementById('filtroTamano').value = '';
            document.getElementById('filtroUbicacion').value = '';
            aplicarFiltros();
        }

        function initMap() {
            // mapa vacío inicial, el real se abre cuando se da clic en "Ver Ubicación"
        }

        document.addEventListener('DOMContentLoaded', function () {
            const busqueda = document.getElementById('busquedaMascota');
            const filtroTamano = document.getElementById('filtroTamano');
            const filtroUbicacion = document.getElementById('filtroUbicacion');
            const limpiar = document.getElementById('limpiarFiltros');

            if (busqueda) {
                busqueda.addEventListener('input', aplicarFiltros);
            }

            if (filtroTamano) {
                filtroTamano.addEventListener('change', aplicarFiltros);
            }

            if (filtroUbicacion) {
                filtroUbicacion.addEventListener('change', aplicarFiltros);
            }

            if (limpiar) {
                limpiar.addEventListener('click', limpiarFiltros);
            }

            aplicarFiltros();
        });
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBc0ayJ2DFtTAuAHyX4X6Dp9Q4ipYSJVPM&callback=initMap">
    </script>

    <div id="footer">
        <div class="container">
            <footer class="glass">
                <div class="footer-content">
                    <div class="footer-links">
                        <a href="#about-us" onclick="showPage('about')" aria-label="Ir a la sección Sobre Nosotros">Sobre Nosotros</a>
                        <a href="#privacy-policy" aria-label="Leer la Política de Privacidad">Política de Privacidad</a>
                        <a href="#terms-of-service" aria-label="Leer los Términos de Servicio">Términos de Servicio</a>
                        <a href="#xml-sitemap" aria-label="Ver el mapa del sitio">Mapa del Sitio</a>
                        <a href="#contact" onclick="showPage('contact')" aria-label="Ir a la sección de contacto">Contacto</a>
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