<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoptar - Huellitas</title>
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <style>
        /* Estilo para el contenedor de las tarjetas de adopción */
.adoptar-cards {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    padding: 20px; /* Espaciado entre las tarjetas */
}

/* Estilo para cada tarjeta de mascota */
.card {
    width: 300px;           /* Ancho fijo para cada tarjeta */
    margin: 10px;
    border-radius: 15px;     /* Bordes redondeados */
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);  /* Sombra sutil */
    background-color: #fff;
    text-align: center;
}

/* Estilo para las imágenes dentro de las tarjetas */
.card img {
    width: 100%;            /* La imagen ocupa el 100% del ancho de la tarjeta */
    height: 200px;          /* Altura fija para la imagen */
    object-fit: cover;      /* Mantener la proporción de la imagen */
    border-radius: 10px;    /* Bordes redondeados en la imagen */
}

/* Títulos y texto dentro de la tarjeta */
.card h3 {
    font-size: 20px;
    padding: 10px;
    color: #333;
    font-weight: bold;
}

/* Descripción de la mascota */
.card p {
    font-size: 14px;
    padding: 0 10px 10px 10px;
    color: #555;
}

/* Estilo para los botones de adoptar y ver ubicación */
.cta-button, .btn-glass-info {
    display: block;
    width: 80%;
    margin: 10px auto;
    padding: 10px;
    background: rgba(255, 255, 255, 0.3);  /* Fondo con transparencia */
    color: #ffffff;
    border-radius: 8px;
    border: none;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
    text-align: center;
}

/* Efecto hover para botones */
.cta-button:hover, .btn-glass-info:hover {
    background-color: rgba(255, 255, 255, 0.5);
}

/* Estilos para el candado (solo visible si el usuario no está autenticado) */
#candado {
    text-align: center;
    padding: 10px;
    background-color: rgba(255, 0, 0, 0.1);
    border-radius: 10px;
}

#candado img {
    width: 30px;
    margin-bottom: 10px;
}

/* Diseño móvil */
@media (max-width: 768px) {
    /* Las tarjetas ocuparán el 100% del ancho en móviles */
    .card {
        width: 90%;            /* Ancho más pequeño en móviles */
        margin: 10px auto;
    }

    .card img {
        height: 180px;        /* Ajustar la altura de la imagen para que encaje mejor */
    }

    .cta-button, .btn-glass-info {
        width: 100%;          /* Los botones ocupan el 100% del ancho en móviles */
    }
}

        /* Estilo para el contenedor del mapa (debajo de las tarjetas) */
        .map-container {
            display: none;            /* Inicialmente oculto */
            position: relative;
            width: 90%;               /* Ancho reducido */
            height: 250px;            /* Altura más pequeña */
            margin-top: 20px;         /* Separación con el contenido */
            border-radius: 15px;      /* Bordes redondeados */
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);  /* Sombras suaves */
            background: rgba(255, 255, 255, 0.7);       /* Fondo translúcido */
            backdrop-filter: blur(10px);                  /* Efecto de blur */
            border: 2px solid rgba(255, 255, 255, 0.6);   /* Borde blanco con opacidad */
        }

        /* Mapa dentro de la sección */
        #mapaUbicacion {
            width: 100%;              /* Ancho completo */
            height: 100%;             /* Altura completa */
            border-radius: 15px;
        }

        /* Botón de cierre */
        .btn-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: rgba(255, 255, 255, 0.5);
            color: #000;
            border: none;
            border-radius: 50%;
            font-size: 18px;
            padding: 8px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Estilo para los botones de ubicación y adoptar */
        .btn-glass-info, .cta-button, .nav-link-select {
            padding: 10px;
            background: rgba(255, 255, 255, 0.3);  /* Fondo con transparencia */
            color: #ffffff;
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        /* Efecto hover para botones */
        .btn-glass-info:hover, .cta-button:hover, .nav-link-select:hover {
            background-color: rgba(255, 255, 255, 0.5);
        }

        /* Diseño móvil */
        @media (max-width: 768px) {
            .map-container {
                width: 100%;  /* En móviles, el mapa ocupa el 100% de la pantalla */
                height: 250px; /* Mantengo la altura pequeña */
            }

            .cta-button, .btn-glass-info {
                font-size: 14px; /* Reducir el tamaño del texto en botones para móvil */
                padding: 8px; /* Reducir el padding */
            }

            .nav-links {
                flex-direction: column;  /* Los links se apilan en móviles */
                text-align: center;
            }

            .nav-link {
                margin-bottom: 10px;
            }

            .nav-link-select {
                font-size: 14px; /* Ajuste de tamaño en móvil */
                padding: 8px; /* Ajuste del tamaño del botón */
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
                        <img src="images/LogoHuellitas.jpg" alt="Logo">
                    </div>
                    <span></span>
                </div>

                <div class="nav-links">
                    <a href="{{ route('home') }}" class="nav-link">Inicio</a>
                    <a href="{{ route('sobreNosotros') }}" class="nav-link">Sobre Nosotros</a>
                    <a href="{{ route('adoptar') }}" class="nav-link">Adoptar</a>
                    <a href="{{ route('contenidoEducativo') }}" class="nav-link">Contenido Educativo</a>

                    @auth('usuario')
                        <form action="{{ route('adoptar') }}" method="GET" style="display:inline;">
                            <select name="filtro" onchange="this.form.submit()" class="nav-link-select">
                                <option value="">Filtrar por tamaño</option>
                                <option value="pequeno">Perros pequeños</option>
                                <option value="mediano">Perros medianos</option>
                                <option value="grande">Perros grandes</option>
                            </select>
                        </form>
                    @endauth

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

    <!-- Vista de las Mascotas -->
    <div class="adoptar-cards">
        @foreach ($mascotas as $mascota)
            <div class="card">
                <img src="{{ $mascota->imagen ?? asset('images/default-dog.jpg') }}" alt="{{ $mascota->nombre }}" 
                     style="width:100%; height:200px; object-fit:cover; border-radius:10px;">
                <h3>{{ $mascota->nombre }}</h3>
                <p>{{ $mascota->descripcion }}</p>
                <p><strong>Tamaño:</strong> {{ ucfirst($mascota->tamano) }}</p>

                @if ($mascota->usuario)
                    <p><em>Publicado por: {{ $mascota->usuario->nombre }} {{ $mascota->usuario->apellidos }}</em></p>
                @else
                    <p><em>Publicado por: Usuario desconocido</em></p>
                @endif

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

                <!-- Mostrar el botón de Ver Ubicación solo si lat y lng están disponibles -->
                @if($mascota->lat && $mascota->lng)
                    <button class="btn-glass-info" onclick="showLocation({{ $mascota->lat }}, {{ $mascota->lng }})">
                        Ver Ubicación
                    </button>
                @else
                    <p><em>Ubicación no disponible</em></p>
                @endif
            </div>
        @endforeach

        <!-- Si no hay mascotas registradas -->
        @if ($mascotas->isEmpty())
            <p style="text-align:center; color:white; margin-top:20px;">No hay mascotas registradas aún 🐶</p>
        @endif
    </div>

    <!-- Contenedor para el mapa -->
    <div id="mapContainer" class="map-container">
        <button class="btn-close" onclick="closeMap()">X</button>
        <div id="mapaUbicacion"></div>
    </div>

    <script>
        function showLocation(lat, lng) {
            // Muestra el contenedor del mapa
            document.getElementById("mapContainer").style.display = "block";
            
            // Inicializa el mapa con las coordenadas de la mascota
            var map = new google.maps.Map(document.getElementById('mapaUbicacion'), {
                center: { lat: lat, lng: lng },
                zoom: 14
            });

            // Coloca el marcador
            var marker = new google.maps.Marker({
                map: map,
                position: { lat: lat, lng: lng },
                title: 'Ubicación del perro'
            });
        }

        function closeMap() {
            // Oculta el contenedor del mapa
            document.getElementById("mapContainer").style.display = "none";
        }

        // Cargar el mapa de Google
        function initMap() {}
        google.maps.event.addDomListener(window, 'load', initMap);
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
