<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huellitas</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">

    <style>
        .map-container #map {
            height: 460px;
            width: 100%;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 6px 30px rgba(0, 0, 0, 0.12);
        }

        .map-section,
        .contact-map-section,
        .home-section {
            padding: 40px 0;
        }

        .contact-map {
            padding: 24px;
        }

        .section-title-pro {
            text-align: center;
            color: #fff;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 12px;
            text-shadow: 0 2px 12px rgba(0,0,0,.25);
        }

        .section-subtitle-pro {
            text-align: center;
            color: rgba(255,255,255,.92);
            max-width: 900px;
            margin: 0 auto 26px auto;
            line-height: 1.6;
        }

        .map-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding: 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .map-toolbar-left {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .map-toolbar-right {
            color: white;
            font-size: 14px;
            font-weight: 700;
            text-shadow: 0 2px 6px rgba(0,0,0,.25);
        }

        .map-filter-label {
            color: white;
            font-size: 14px;
            font-weight: 700;
        }

        .map-filter-select,
        .map-filter-button {
            padding: 10px 12px;
            border-radius: 10px;
            border: none;
            outline: none;
            font-size: 14px;
        }

        .map-filter-select {
            min-width: 180px;
            background: rgba(255, 255, 255, 0.95);
            color: #1f2937;
        }

        .map-filter-button {
            background: rgba(255, 255, 255, 0.22);
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .map-filter-button:hover {
            background: rgba(255, 255, 255, 0.35);
        }

        .pro-grid-3,
        .pro-grid-4,
        .featured-grid {
            display: grid;
            gap: 20px;
        }

        .pro-grid-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .pro-grid-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .featured-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .pro-card {
            padding: 24px;
            border-radius: 18px;
            background: rgba(255,255,255,.11);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,.12);
            color: #fff;
        }

        .pro-card h3,
        .pro-card h4 {
            color: #fff;
            margin-bottom: 10px;
        }

        .pro-card p {
            color: rgba(255,255,255,.92);
            line-height: 1.6;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 8px;
            color: #fff;
        }

        .stat-label {
            color: rgba(255,255,255,.9);
            font-weight: 600;
        }

        .step-icon {
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .cta-home {
            text-align: center;
            padding: 34px 26px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(44,174,221,.22), rgba(255,255,255,.10));
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 14px 30px rgba(0,0,0,.14);
            margin-top: 26px;
            color: white;
        }

        .cta-home h3 {
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 12px;
        }

        .cta-home p {
            max-width: 760px;
            margin: 0 auto 18px auto;
            color: rgba(255,255,255,.92);
        }

        .cta-home-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .cta-main-btn,
        .cta-secondary-btn {
            padding: 12px 18px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 800;
            letter-spacing: .02em;
            transition: .2s ease;
            display: inline-block;
        }

        .cta-main-btn {
            background: linear-gradient(135deg, #2CAEDD, #1a8ab3);
            color: white;
            box-shadow: 0 8px 20px rgba(26, 138, 179, .35);
        }

        .cta-secondary-btn {
            background: rgba(255,255,255,.18);
            color: white;
        }

        .cta-main-btn:hover,
        .cta-secondary-btn:hover {
            transform: translateY(-1px);
            opacity: .96;
        }

        .featured-card {
            border-radius: 20px;
            overflow: hidden;
            background: rgba(255,255,255,.12);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 12px 28px rgba(0,0,0,.14);
            color: white;
            display: flex;
            flex-direction: column;
        }

        .featured-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .featured-card-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .featured-card h4 {
            font-size: 1.2rem;
            font-weight: 800;
            margin-bottom: 10px;
            color: #fff;
        }

        .featured-card p {
            color: rgba(255,255,255,.92);
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .featured-actions {
            margin-top: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 10px;
        }

        .featured-btn {
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            color: white;
            background: linear-gradient(135deg, #2CAEDD, #1a8ab3);
        }

        .featured-btn.secondary {
            background: linear-gradient(135deg, #6b7280, #4b5563);
        }

        .featured-btn.success {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .featured-btn.warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .featured-adopt-form,
        .mini-adopt-form {
            margin: 0;
        }

        .dog-card {
            margin: 5px 8px 10px;
            padding: 10px 10px 12px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .dog-card.hidden {
            display: none;
        }

        .dog-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .dog-card-title {
            font-size: 13px;
            font-weight: 700;
            color: #333;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .dog-card-title span.emoji {
            font-size: 16px;
        }

        .dog-card-pill {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            background: rgba(44, 174, 221, 0.12);
            color: #2CAEDD;
            padding: 3px 8px;
            border-radius: 999px;
            font-weight: 600;
        }

        .dog-card-body {
            display: grid;
            grid-template-columns: 80px 1fr;
            gap: 8px;
        }

        .dog-card-image-wrapper {
            background: #f4f7fb;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dog-image {
            width: 100%;
            height: 80px;
            object-fit: cover;
        }

        .dog-card-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .dog-name {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
            color: #333;
        }

        .dog-size,
        .dog-location {
            font-size: 12px;
            margin: 0;
            color: #555;
        }

        .dog-description {
            font-size: 12px;
            margin: 2px 0;
            color: #444;
        }

        .dog-location {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .dog-location-icon {
            width: 12px;
            height: 12px;
            fill: #2CAEDD;
        }

        .dog-button {
            margin-top: 4px;
            align-self: flex-start;
            background: linear-gradient(135deg, #2CAEDD, #1a8ab3);
            color: #fff;
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            box-shadow: 0 4px 10px rgba(26, 138, 179, 0.35);
            transition: transform 0.12s ease, box-shadow 0.12s ease, opacity 0.12s ease;
        }

        .dog-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 15px rgba(26, 138, 179, 0.45);
            opacity: 0.96;
        }

        .map-pet-card {
            width: 290px;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #1f2937;
        }

        .map-pet-card img {
            width: 100%;
            height: 155px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
            display: block;
        }

        .map-pet-card h4 {
            margin: 0 0 8px 0;
            font-size: 16px;
            font-weight: 800;
            color: #111827;
        }

        .map-pet-card p {
            margin: 0 0 6px 0;
            font-size: 13px;
            line-height: 1.4;
            color: #374151;
        }

        .map-pet-card .map-pet-address {
            font-size: 12px;
            color: #4b5563;
        }

        .map-pet-card .map-pet-desc {
            max-height: 56px;
            overflow: hidden;
        }

        .map-pet-card .map-pet-actions {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .map-pet-card .map-pet-btn {
            display: inline-block;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .03em;
            color: white;
            background: linear-gradient(135deg, #2CAEDD, #1a8ab3);
            border: none;
            cursor: pointer;
        }

        .map-pet-card .map-pet-btn.secondary {
            background: linear-gradient(135deg, #6b7280, #4b5563);
        }

        .map-pet-card .map-pet-btn.success {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .map-pet-card .map-pet-btn.warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        @media (max-width: 992px) {
            .pro-grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .pro-grid-3,
            .featured-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .map-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .map-toolbar-left {
                flex-direction: column;
                align-items: stretch;
            }

            .map-filter-select,
            .map-filter-button {
                width: 100%;
            }

            .pro-grid-4 {
                grid-template-columns: 1fr;
            }

            .cta-home h3 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>

<body>
    <div class="bg-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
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
                </div>

                <div class="nav-links">
                    <a href="{{ route('home') }}" aria-label="Ir a la página principal">Inicio</a>
                    <a href="{{ route('sobreNosotros') }}" aria-label="Saber más sobre Huellitas">Sobre Nosotros</a>
                    <a href="{{ route('adoptar') }}" aria-label="Ver perros disponibles para adopción">Adoptar</a>
                    <a href="{{ route('contenidoEducativo') }}" aria-label="Acceder al contenido educativo">Contenido Educativo</a>

                    @auth('usuario')
                        @php
                            $usuario = Auth::guard('usuario')->user();
                        @endphp

                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="nav-link-btn" aria-label="Cerrar sesión">Cerrar Sesión</button>
                        </form>

                        <a href="{{ route('perfil') }}" aria-label="Ver perfil">
                            <img src="{{ $usuario->imagen_base64 }}"
                                 alt="Foto de perfil de {{ $usuario->nombre }}"
                                 width="40" height="40"
                                 style="border-radius: 50%; object-fit: cover; margin-left: 10px; cursor: pointer; transition: transform 0.2s;"
                                 onmouseover="this.style.transform='scale(1.1)'"
                                 onmouseout="this.style.transform='scale(1)'">
                        </a>
                    @endauth

                    @guest('usuario')
                        <a href="{{ route('login') }}" aria-label="Iniciar sesión">Iniciar Sesión</a>
                    @endguest
                </div>
            </nav>
        </div>
    </header>
 
    <div id="home" class="page active">
        <div class="container">
            <div class="content-wrapper">
                <section class="hero-wrapper">
                    <div class="hero-title">
                        <h1>Bienvenidos a Huellitas</h1>
                    </div>
                    <div class="hero">
                        <div class="hero-image">
                            <img src="{{ asset('images/huellitas.jpg') }}" alt="Perro rescatado esperando ser adoptado" />
                        </div>
                    </div>
                </section>

                <section class="features">
                    <div class="feature-card glass">
                        <div class="feature-icon">🏠</div>
                        <h3>Refugios para Perros</h3>
                        <p>Huellitas conecta a perros rescatados con refugios locales, proporcionando atención médica y cuidados básicos hasta encontrarles un hogar.</p>
                    </div>

                    <div class="feature-card glass">
                        <div class="feature-icon">🐾</div>
                        <h3>Adopción</h3>
                        <p>Las personas interesadas en adoptar pueden ver perfiles detallados de perros disponibles y dar el primer paso hacia una adopción responsable.</p>
                    </div>

                    <div class="feature-card glass">
                        <div class="feature-icon">❤️</div>
                        <h3>Voluntariado</h3>
                        <p>La plataforma impulsa una comunidad comprometida con el rescate, cuidado y bienestar de los perros en situación vulnerable.</p>
                    </div>
                </section>

                <section class="home-section">
                    <h2 class="section-title-pro">Cómo funciona Huellitas</h2>
                    <p class="section-subtitle-pro">
                        Queremos que adoptar sea un proceso cercano, claro y responsable. Explora mascotas, conoce su ubicación y comienza su adopción desde una experiencia más humana.
                    </p>

                    <div class="pro-grid-3">
                        <div class="pro-card">
                            <div class="step-icon">🔍</div>
                            <h3>Descubre mascotas</h3>
                            <p>Conoce perfiles, tamaño, descripción y zona donde se encuentran para elegir con más información.</p>
                        </div>
                        <div class="pro-card">
                            <div class="step-icon">📍</div>
                            <h3>Ubícalas en el mapa</h3>
                            <p>Visualiza rápidamente dónde están y filtra por tamaño para encontrar la mascota ideal para ti.</p>
                        </div>
                        <div class="pro-card">
                            <div class="step-icon">❤️</div>
                            <h3>Inicia la adopción</h3>
                            <p>Desde el catálogo o desde el mapa puedes dar el siguiente paso y comenzar el proceso de adopción.</p>
                        </div>
                    </div>
                </section>

                <section class="home-section">
                    <h2 class="section-title-pro">Nuestro impacto</h2>
                    <p class="section-subtitle-pro">
                        Cada adopción cambia la historia de una mascota y transforma también la de una familia.
                    </p>

                    <div class="pro-grid-4">
                        <div class="pro-card">
                            <div class="stat-number">{{ count($mascotas ?? []) }}</div>
                            <div class="stat-label">Mascotas registradas</div>
                        </div>
                        <div class="pro-card">
                            <div class="stat-number">{{ collect($mascotas ?? [])->whereNotNull('lat')->whereNotNull('lng')->count() }}</div>
                            <div class="stat-label">Con ubicación activa</div>
                        </div>
                        <div class="pro-card">
                            <div class="stat-number">{{ collect($mascotas ?? [])->filter(function($m){ return in_array(strtolower($m->tamano ?? ''), ['pequeño','pequeno']); })->count() }}</div>
                            <div class="stat-label">Pequeños</div>
                        </div>
                        <div class="pro-card">
                            <div class="stat-number">{{ collect($mascotas ?? [])->filter(function($m){ return strtolower($m->tamano ?? '') === 'mediano'; })->count() }}</div>
                            <div class="stat-label">Medianos</div>
                        </div>
                    </div>
                </section>

                <section class="map-section">
                    <div class="contact-map glass">
                        <h2 class="section-title-pro" style="margin-bottom:16px;">Mascotas disponibles en el mapa</h2>
                        <p class="section-subtitle-pro" style="margin-bottom:18px;">
                            Pasa el cursor por cada marcador para ver la información de la mascota. También puedes adoptar directamente desde la card del mapa.
                        </p>

                        <div class="map-toolbar">
                            <div class="map-toolbar-left">
                                <label for="mapSizeFilter" class="map-filter-label">Filtrar por tamaño:</label>
                                <select id="mapSizeFilter" class="map-filter-select">
                                    <option value="">Todas las mascotas</option>
                                    <option value="pequeno">Pequeño</option>
                                    <option value="mediano">Mediano</option>
                                    <option value="grande">Grande</option>
                                </select>

                                <button type="button" id="resetMapFilter" class="map-filter-button">
                                    Limpiar filtro
                                </button>
                            </div>

                            <div class="map-toolbar-right">
                                Mascotas visibles en mapa: <span id="mapVisibleCount">0</span>
                            </div>
                        </div>

                        <div class="map-container" style="position: relative; z-index: 50;">
                            <div id="map" aria-label="Mapa de ubicación de Huellitas y mascotas"></div>
                        </div>
                    </div>
                </section>

                <section class="home-section">
                    <h2 class="section-title-pro">Mascotas destacadas</h2>
                    <p class="section-subtitle-pro">
                        Algunas de las mascotas más recientes para que puedas conocerlas rápidamente y adoptar desde aquí.
                    </p>

                    <div class="featured-grid">
                        @forelse(collect($mascotas ?? [])->take(3) as $mascota)
                            @php
                                $imagenMascota = asset('images/default-dog.jpg');
                                if (!empty($mascota->imagen) && is_string($mascota->imagen)) {
                                    if (\Illuminate\Support\Str::startsWith($mascota->imagen, ['http://', 'https://', 'data:image', '/'])) {
                                        $imagenMascota = $mascota->imagen;
                                    }
                                }
                            @endphp

                            <div class="featured-card">
                                <img src="{{ $imagenMascota }}" alt="{{ $mascota->nombre }}">
                                <div class="featured-card-body">
                                    <h4>{{ $mascota->nombre }}</h4>
                                    <p><strong>Tamaño:</strong> {{ $mascota->tamano ?? 'No especificado' }}</p>
                                    <p><strong>Dirección:</strong> {{ $mascota->direccion ?? 'Ubicación no disponible' }}</p>
                                    <p>{{ $mascota->descripcion ?? 'Sin descripción disponible.' }}</p>

                                    <div class="featured-actions">
                                        <a href="{{ route('adoptar') }}" class="featured-btn secondary">Ver catálogo</a>

                                        @auth('usuario')
                                            <form action="{{ route('formadoptar') }}" method="GET" class="featured-adopt-form">
                                                <input type="hidden" name="mascota_id" value="{{ $mascota->id }}">
                                                <button type="submit" class="featured-btn success">Adoptar</button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}" class="featured-btn warning">Inicia sesión</a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="pro-card" style="grid-column: 1 / -1; text-align:center;">
                                <h3>Sin mascotas por mostrar</h3>
                                <p>Cuando registres mascotas con ubicación, aparecerán aquí para destacarlas en la página principal.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="home-section">
                    <div class="cta-home">
                        <h3>Haz la diferencia hoy</h3>
                        <p>
                            Un hogar responsable puede cambiar una vida para siempre. Explora el mapa, conoce sus historias y da el primer paso para adoptar.
                        </p>
                        <div class="cta-home-actions">
                            <a href="{{ route('adoptar') }}" class="cta-main-btn">Ver catálogo completo</a>
                            @auth('usuario')
                                <a href="{{ route('perfil') }}" class="cta-secondary-btn">Ir a mi perfil</a>
                            @else
                                <a href="{{ route('login') }}" class="cta-secondary-btn">Iniciar sesión</a>
                            @endauth
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
    
    <div id="contact" class="page">
        <div class="container">
            <div class="content-wrapper">
                <section class="contact-grid">
                    <div class="contact-form glass">
                        <h2>Get In Touch</h2>
                        <form>
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <input type="text" id="subject" name="subject" placeholder="What's this about?">
                            </div>
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" placeholder="Tell us about your project..." required></textarea>
                            </div>
                            <button type="submit" class="cta-button">Send Message</button>
                        </form>
                    </div>

                    <div class="contact-info glass">
                        <h2>Contact Information</h2>
                        <div class="contact-item">
                            <div class="contact-item-icon">📧</div>
                            <div class="contact-item-text">
                                <h4>Email</h4>
                                <p>hello@glossytouch.com</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-item-icon">📞</div>
                            <div class="contact-item-text">
                                <h4>Phone</h4>
                                <p>+1 (555) 123-4567</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-item-icon">📍</div>
                            <div class="contact-item-text">
                                <h4>Address</h4>
                                <p>123 Design Street<br>Creative District, CD 12345</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-item-icon">🕒</div>
                            <div class="contact-item-text">
                                <h4>Business Hours</h4>
                                <p>Mon-Fri: 9AM-6PM<br>Sat-Sun: 10AM-4PM</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    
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

    <div id="chat-bubble" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; background-color: #2CAEDD; border-radius: 50%; display: flex; justify-content: center; align-items: center; color: #fff; font-size: 28px; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.2); z-index: 1000;">💬</div>
    
    <div id="chat-window" style="position: fixed; bottom: 100px; right: 25px; width: 350px; max-width: 90%; height: 450px; background-color: #fff; border-radius: 15px; box-shadow: 0px 8px 20px rgba(0,0,0,0.3); display: none; flex-direction: column; overflow: hidden; z-index: 1000;">
        <div id="chat-header" style="background-color: #2CAEDD; color: white; padding: 15px; font-weight: bold; text-align: center; position: relative;">Chatbot Huellitas
            <button id="close-chat" style="position: absolute; top: 5px; right: 10px; background: transparent; border: none; color: white; font-size: 18px; cursor: pointer;">✖</button>
        </div>

        <div id="chat-messages" style="flex: 1; padding: 10px; overflow-y: auto; background-color: #f7f7f7; display: flex; flex-direction: column; gap: 5px;"></div>

        <div id="recommended-dog-card" class="dog-card hidden">
            <div class="dog-card-header">
                <div class="dog-card-title">
                    <span class="emoji">🐾</span>
                    <span>Recomendación especial para ti</span>
                </div>
                <span class="dog-card-pill">Huellibot</span>
            </div>
            <div class="dog-card-body">
                <div class="dog-card-image-wrapper">
                    <img id="perro-img" src="" alt="Perro recomendado" class="dog-image">
                </div>
                <div class="dog-card-info">
                    <h4 id="perro-nombre" class="dog-name"></h4>
                    <p class="dog-size"><strong>Tamaño:</strong> <span id="perro-tamano"></span></p>
                    <p class="dog-description" id="perro-descripcion"></p>
                    <p class="dog-location">
                        <svg class="dog-location-icon" viewBox="0 0 24 24">
                            <path d="M12 2C8.7 2 6 4.7 6 8c0 4.2 6 12 6 12s6-7.8 6-12c0-3.3-2.7-6-6-6zm0 8.2c-1.2 0-2.2-1-2.2-2.2S10.8 5.8 12 5.8s2.2 1 2.2 2.2S13.2 10.2 12 10.2z"/>
                        </svg>
                        <span id="perro-direccion"></span>
                    </p>
                    <a id="perro-ver-mas" href="#" class="dog-button" target="_blank">Ver detalles</a>
                </div>
            </div>
        </div>

        <div id="chat-input" style="display:flex; padding:10px; gap:5px;">
            <input type="text" id="chat-message-input" placeholder="Escribe tu mensaje..." style="flex:1; padding:10px; border-radius:8px; border:1px solid #ccc;">
            <button type="button" id="chat-send" style="padding:10px 15px; background-color:#2CAEDD; color:white; border:none; border-radius:8px; cursor:pointer;">Enviar</button>
        </div>
    </div>

    <script>
        const mascotasMapa = [
            @foreach($mascotas ?? [] as $mascota)
            {
                id: {{ $mascota->id }},
                nombre: @json($mascota->nombre ?? ''),
                tamano: @json($mascota->tamano ?? ''),
                descripcion: @json($mascota->descripcion ?? ''),
                direccion: @json($mascota->direccion ?? ''),
                lat: {{ $mascota->lat ?? 'null' }},
                lng: {{ $mascota->lng ?? 'null' }},
                imagen: @json(asset('images/default-dog.jpg'))
            },
            @endforeach
        ];

        const usuarioAutenticado = @json(Auth::guard('usuario')->check());
        const loginUrl = @json(route('login'));
        const formAdoptarUrl = @json(route('formadoptar'));
        const catalogoUrl = @json(route('adoptar'));
    </script>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatBubble   = document.getElementById('chat-bubble');
            const chatWindow   = document.getElementById('chat-window');
            const closeChat    = document.getElementById('close-chat');
            const sendButton   = document.getElementById('chat-send');
            const messageInput = document.getElementById('chat-message-input');
            const chatMessages = document.getElementById('chat-messages');
            const csrfToken    = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const nombreUsuario = @auth('usuario')
                "{{ addslashes(Auth::guard('usuario')->user()->nombre) }}"
            @else
                null
            @endauth;

            const recommendedCard = document.getElementById('recommended-dog-card');
            const perroImg        = document.getElementById('perro-img');
            const perroNombre     = document.getElementById('perro-nombre');
            const perroTamano     = document.getElementById('perro-tamano');
            const perroDescripcion= document.getElementById('perro-descripcion');
            const perroDireccion  = document.getElementById('perro-direccion');
            const perroVerMas     = document.getElementById('perro-ver-mas');

            chatBubble.addEventListener('click', () => {
                chatWindow.style.display = 'flex';
                messageInput.focus();
            });

            closeChat.addEventListener('click', () => {
                chatWindow.style.display = 'none';
            });

            function addMessage(text, sender) {
                const msg = document.createElement('div');
                msg.textContent = text;
                msg.style.padding = '8px 10px';
                msg.style.borderRadius = '10px';
                msg.style.maxWidth = '80%';
                msg.style.wordWrap = 'break-word';
                msg.style.marginBottom = '8px';
                msg.style.alignSelf = sender === 'user' ? 'flex-end' : 'flex-start';
                msg.style.backgroundColor = sender === 'user' ? '#2CAEDD' : '#E5E5EA';
                msg.style.color = sender === 'user' ? 'white' : 'black';
                chatMessages.appendChild(msg);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            function sendMessage() {
                const message = messageInput.value.trim();
                if (!message) return;

                addMessage(message, 'user');
                messageInput.value = '';

                fetch("{{ route('chat.send') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        message: message,
                        nombre_usuario: nombreUsuario
                    })
                })
                .then(response => response.json())
                .then(data => {
                    addMessage(data.chatbotReply || 'No hubo respuesta del chatbot.', 'bot');

                    if (data.recommended_dog) {
                        const perro = data.recommended_dog;

                        recommendedCard.classList.remove('hidden');

                        perroNombre.textContent      = perro.nombre || '';
                        perroTamano.textContent      = perro.tamano || '';
                        perroDescripcion.textContent = perro.descripcion || 'Este lomito está listo para encontrar un hogar lleno de amor 💚';
                        perroDireccion.textContent   = perro.direccion || 'Zona a confirmar con el refugio';

                        if (perro.imagen_base64) {
                            perroImg.src = 'data:image/jpeg;base64,' + perro.imagen_base64;
                            perroImg.style.display = 'block';
                        } else {
                            perroImg.style.display = 'none';
                        }

                        perroVerMas.href = `/mascotas/${perro.id}`;
                    } else {
                        recommendedCard.classList.add('hidden');
                    }
                })
                .catch(err => {
                    addMessage('Error al comunicarse con el chatbot.', 'bot');
                    console.error(err);
                });
            }

            sendButton.addEventListener('click', sendMessage);

            messageInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    sendMessage();
                    e.preventDefault();
                }
            });
        });
    </script>
    
    <script>
        let mapaPrincipal = null;
        let infoWindowGlobal = null;
        let clustererGlobal = null;
        let marcadoresGlobales = [];
        let mascotasValidasGlobales = [];

        function normalizarTamano(valor) {
            if (!valor) return '';
            return String(valor)
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/ñ/g, 'n')
                .trim();
        }

        function escaparHtml(texto) {
            if (texto === null || texto === undefined) return '';
            return String(texto)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function construirAccionesMascota(mascota) {
            const urlDetalle = `/mascotas/${mascota.id}`;
            const botonFicha = `<a href="${urlDetalle}" class="map-pet-btn">Ver ficha</a>`;
            const botonCatalogo = `<a href="${catalogoUrl}" class="map-pet-btn secondary">Ir a catálogo</a>`;

            let botonAdoptar = '';
            if (usuarioAutenticado) {
                botonAdoptar = `
                    <form action="${formAdoptarUrl}" method="GET" class="mini-adopt-form">
                        <input type="hidden" name="mascota_id" value="${mascota.id}">
                        <button type="submit" class="map-pet-btn success">Adoptar</button>
                    </form>
                `;
            } else {
                botonAdoptar = `<a href="${loginUrl}" class="map-pet-btn warning">Inicia sesión</a>`;
            }

            return `${botonFicha}${botonCatalogo}${botonAdoptar}`;
        }

        function construirCardMascota(mascota) {
            const imagen = mascota.imagen || "{{ asset('images/default-dog.jpg') }}";
            const nombre = escaparHtml(mascota.nombre || 'Mascota sin nombre');
            const tamano = escaparHtml(mascota.tamano || 'No especificado');
            const direccion = escaparHtml(mascota.direccion || 'Ubicación no disponible');
            const descripcion = escaparHtml(mascota.descripcion || 'Sin descripción disponible.');

            return `
                <div class="map-pet-card">
                    <img src="${imagen}" alt="${nombre}">
                    <h4>${nombre}</h4>
                    <p><strong>Tamaño:</strong> ${tamano}</p>
                    <p class="map-pet-address"><strong>Dirección:</strong> ${direccion}</p>
                    <p class="map-pet-desc"><strong>Descripción:</strong> ${descripcion}</p>
                    <div class="map-pet-actions">
                        ${construirAccionesMascota(mascota)}
                    </div>
                </div>
            `;
        }

        function actualizarContadorMapa(total) {
            const contador = document.getElementById('mapVisibleCount');
            if (contador) contador.textContent = total;
        }

        function limpiarMarcadoresYCluster() {
            if (clustererGlobal) {
                clustererGlobal.clearMarkers();
                clustererGlobal = null;
            }

            marcadoresGlobales.forEach(marker => marker.setMap(null));
            marcadoresGlobales = [];
        }

        function aplicarFiltroMapa() {
            if (!mapaPrincipal || typeof google === 'undefined') return;

            const filtro = normalizarTamano(document.getElementById('mapSizeFilter')?.value || '');
            limpiarMarcadoresYCluster();

            const bounds = new google.maps.LatLngBounds();
            const iconoPerro = {
                url: "https://cdn-icons-png.flaticon.com/512/616/616408.png",
                scaledSize: new google.maps.Size(38, 38),
                anchor: new google.maps.Point(19, 19)
            };

            const mascotasFiltradas = mascotasValidasGlobales.filter(mascota => {
                if (!filtro) return true;
                return normalizarTamano(mascota.tamano) === filtro;
            });

            mascotasFiltradas.forEach((mascota) => {
                const posicion = {
                    lat: parseFloat(mascota.lat),
                    lng: parseFloat(mascota.lng)
                };

                const marker = new google.maps.Marker({
                    position: posicion,
                    map: mapaPrincipal,
                    title: mascota.nombre || 'Mascota',
                    icon: iconoPerro
                });

                const contenido = construirCardMascota(mascota);

                marker.addListener('mouseover', () => {
                    infoWindowGlobal.setContent(contenido);
                    infoWindowGlobal.open(mapaPrincipal, marker);
                });

                marker.addListener('click', () => {
                    infoWindowGlobal.setContent(contenido);
                    infoWindowGlobal.open(mapaPrincipal, marker);
                });

                marcadoresGlobales.push(marker);
                bounds.extend(posicion);
            });

            if (mascotasFiltradas.length > 0) {
                clustererGlobal = new markerClusterer.MarkerClusterer({
                    map: mapaPrincipal,
                    markers: marcadoresGlobales
                });
            }

            actualizarContadorMapa(mascotasFiltradas.length);

            if (mascotasFiltradas.length > 1) {
                mapaPrincipal.fitBounds(bounds);
            } else if (mascotasFiltradas.length === 1) {
                mapaPrincipal.setCenter(bounds.getCenter());
                mapaPrincipal.setZoom(15);
            } else {
                const centroDefault = { lat: 19.4326, lng: -99.1332 };
                mapaPrincipal.setCenter(centroDefault);
                mapaPrincipal.setZoom(12);
                if (infoWindowGlobal) infoWindowGlobal.close();
            }
        }

        function initMap() {
            const centroDefault = { lat: 19.4326, lng: -99.1332 };

            mapaPrincipal = new google.maps.Map(document.getElementById('map'), {
                zoom: 12,
                center: centroDefault,
                styles: [
                    { elementType: 'geometry', stylers: [{ color: '#f5f5f5' }] },
                    { elementType: 'labels.icon', stylers: [{ visibility: 'off' }] },
                    { elementType: 'labels.text.fill', stylers: [{ color: '#616161' }] },
                    { elementType: 'labels.text.stroke', stylers: [{ color: '#f5f5f5' }] },
                    { featureType: 'administrative.land_parcel', elementType: 'labels.text.fill', stylers: [{ color: '#bdbdbd' }] },
                    { featureType: 'poi', elementType: 'geometry', stylers: [{ color: '#eeeeee' }] },
                    { featureType: 'poi', elementType: 'labels.text.fill', stylers: [{ color: '#757575' }] },
                    { featureType: 'poi.park', elementType: 'geometry', stylers: [{ color: '#e5e5e5' }] },
                    { featureType: 'poi.park', elementType: 'labels.text.fill', stylers: [{ color: '#9e9e9e' }] },
                    { featureType: 'road', elementType: 'geometry', stylers: [{ color: '#ffffff' }] },
                    { featureType: 'road.arterial', elementType: 'labels.text.fill', stylers: [{ color: '#757575' }] },
                    { featureType: 'road.highway', elementType: 'geometry', stylers: [{ color: '#dadada' }] },
                    { featureType: 'road.highway', elementType: 'labels.text.fill', stylers: [{ color: '#616161' }] },
                    { featureType: 'transit.line', elementType: 'geometry', stylers: [{ color: '#e5e5e5' }] },
                    { featureType: 'transit.station', elementType: 'geometry', stylers: [{ color: '#eeeeee' }] },
                    { featureType: 'water', elementType: 'geometry', stylers: [{ color: '#c9c9c9' }] },
                    { featureType: 'water', elementType: 'labels.text.fill', stylers: [{ color: '#9e9e9e' }] }
                ]
            });

            infoWindowGlobal = new google.maps.InfoWindow();

            mascotasValidasGlobales = (mascotasMapa || []).filter((mascota) => {
                return !(
                    mascota.lat === null ||
                    mascota.lng === null ||
                    isNaN(parseFloat(mascota.lat)) ||
                    isNaN(parseFloat(mascota.lng))
                );
            });

            if (mascotasValidasGlobales.length === 0) {
                new google.maps.Marker({
                    position: centroDefault,
                    map: mapaPrincipal,
                    title: "Huellitas"
                });
                actualizarContadorMapa(0);
                return;
            }

            aplicarFiltroMapa();

            const filtroSelect = document.getElementById('mapSizeFilter');
            const resetBtn = document.getElementById('resetMapFilter');

            if (filtroSelect) {
                filtroSelect.addEventListener('change', aplicarFiltroMapa);
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    if (filtroSelect) filtroSelect.value = '';
                    aplicarFiltroMapa();
                });
            }
        }
    </script>

    <script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>
    <script async
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBc0ayJ2DFtTAuAHyX4X6Dp9Q4ipYSJVPM&callback=initMap">
    </script>
</body>
</html>