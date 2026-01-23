<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huellitas - Contenido Educativo</title>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>

    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
    <script src="{{ asset('scripts.js') }}"></script>

    <style>
        /* ======== CONTENIDO EDUCATIVO - CARRUSEL ======== */

        .edu-wrapper {
            max-width: 1200px;
            margin: 80px auto 60px;
            text-align: center;
            position: relative;
            z-index: 2; /* por encima de los circulitos de fondo */
        }

        .edu-wrapper h1 {
            text-align: center !important;
            font-size: 2.6rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-bottom: 10px;
            color: #f9fafb;
        }

        .edu-wrapper .subtitulo-edu {
            text-align: center;
            color: #e5e7eb;
            font-size: 0.95rem;
            margin-bottom: 32px;
        }

        /* Contenedor del carrusel */
        .edu-carousel {
            position: relative;
            width: 100%;
            height: 440px; /* más alto para tarjetas grandes */
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: visible;
            margin-top: 0;
        }

        /* Cada slide */
        .edu-slide {
            position: absolute;
            width: min(430px, 90%); /* tarjetas más grandes */
            transition:
                transform 0.5s ease,
                opacity 0.5s ease,
                filter 0.5s ease,
                z-index 0.5s ease;
            opacity: 0;
            pointer-events: none;
        }

        /* Tarjeta */
        .edu-slide .card {
            width: 100%;
            border-radius: 22px;
            overflow: hidden;
            background: rgba(164, 119, 170, 0.96);
            border: 1px solid rgba(148, 163, 184, 0.45);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.8);
            display: flex;
            flex-direction: column;
        }

        .card-img-top {
            width: 100%;
            height: 260px; /* imagen más alta */
            object-fit: cover;
            display: block;
        }

        .card-body {
            padding: 18px 20px 20px;
            color: #e5e7eb;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .card-title {
            font-size: 1.18rem;
            font-weight: 700;
            margin-bottom: 4px;
            color: #f9fafb;
        }

        .card-text {
            font-size: 0.93rem;
            line-height: 1.5;
            opacity: 0.9;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Estados del carrusel */
        .edu-slide.is-center {
            transform: translateX(0) scale(1);
            opacity: 1;
            z-index: 3;
            pointer-events: auto;
            filter: brightness(1.05);
        }

        .edu-slide.is-left {
            transform: translateX(-320px) scale(0.86);
            opacity: 0.78;
            z-index: 2;
            filter: blur(0.3px) brightness(0.95);
        }

        .edu-slide.is-right {
            transform: translateX(320px) scale(0.86);
            opacity: 0.78;
            z-index: 2;
            filter: blur(0.3px) brightness(0.95);
        }

        .edu-slide.is-hidden {
            transform: translateX(0) scale(0.6);
            opacity: 0;
            z-index: 1;
        }

        /* Dots del carrusel */
        .edu-dots {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .edu-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: rgba(148, 163, 184, 0.5);
            transition: all 0.3s ease;
        }

        .edu-dot.is-active {
            width: 18px;
            background: #facc15;
        }

        /* Mensaje cuando no hay contenido */
        .edu-empty {
            text-align: center;
            margin-top: 40px;
            color: #f9fafb;
            font-size: 1rem;
        }

        /* Responsive ajustes */
        @media (max-width: 992px) {
            .edu-slide.is-left {
                transform: translateX(-240px) scale(0.84);
            }

            .edu-slide.is-right {
                transform: translateX(240px) scale(0.84);
            }
        }

        @media (max-width: 600px) {
            .edu-wrapper {
                margin-top: 50px;
                padding: 0 14px;
            }

            .edu-carousel {
                height: 400px;
            }

            .edu-slide {
                width: 100%;
            }

            .edu-slide.is-left,
            .edu-slide.is-right {
                transform: translateX(0) scale(0.84);
                opacity: 0.45;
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
    </div>

     <!-- HEADER -->
<header>
    <div class="container">
        <nav class="glass">
            <div class="logo" onclick="showPage('home')">
                <div class="logo-icon">
                    <img src="{{ asset('images/LogoHuellitas.jpg') }}" alt="Logo">
                </div>
            </div>

            <div class="nav-links">
                <a href="{{ route('home') }}">Inicio</a>
                <a href="{{ route('sobreNosotros') }}">Sobre Nosotros</a>
                <a href="{{ route('adoptar') }}">Adoptar</a>

                <!-- Contenido Educativo con el mismo estilo que los demás -->
                <a href="{{ route('contenidoEducativo') }}">Contenido Educativo</a>

                {{-- Si el usuario ha iniciado sesión --}}
                @auth('usuario')
                    @php
                        $usuario = Auth::guard('usuario')->user();
                    @endphp

                    {{-- Botón de cierre de sesión con mismo estilo que los links --}}
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="nav-link-btn">Cerrar Sesión</button>
                    </form>

                    {{-- Foto de perfil --}}
                    <a href="{{ route('perfil') }}">
                        <img src="{{ $usuario->imagen_base64 }}" 
                             alt="Foto de perfil"
                             width="40" height="40"
                             style="border-radius: 50%; object-fit: cover; margin-left: 10px; cursor: pointer; transition: transform 0.2s;"
                             onmouseover="this.style.transform='scale(1.1)'"
                             onmouseout="this.style.transform='scale(1)'">
                    </a>
                @endauth

                {{-- Si no ha iniciado sesión --}}
                @guest('usuario')
                    <a href="{{ route('login') }}">Iniciar Sesión</a>
                @endguest
            </div>
        </nav>
    </div>
</header>


     <div class="hero-title">
        <h1>Contenido Educativo </h1>
    </div>
         

        @if($contenidos->isEmpty())
            <p class="edu-empty">
                Aún no hay contenido educativo disponible 🐶<br>
                Muy pronto tendremos información para ti.
            </p>
        @else
            <div class="edu-carousel" id="eduCarousel">
                @foreach($contenidos as $index => $contenido)
                    <div class="edu-slide" data-index="{{ $index }}">
                        <div class="card">
                            {{-- Imagen en base64 que sube el admin --}}
                            @if($contenido->img)
                                <img src="{{ $contenido->img }}"
                                     class="card-img-top"
                                     alt="{{ $contenido->titulo }}">
                            @else
                                <img src="https://via.placeholder.com/400x250?text=Huellitas"
                                     class="card-img-top"
                                     alt="Contenido educativo">
                            @endif

                            <div class="card-body">
                                <h5 class="card-title">{{ $contenido->titulo }}</h5>
                                <p class="card-text">
                                    {{ \Illuminate\Support\Str::limit($contenido->informacion, 220) }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Dots inferiores --}}
            <div class="edu-dots" id="eduDots">
                @foreach($contenidos as $index => $contenido)
                    <div class="edu-dot" data-index="{{ $index }}"></div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slides = Array.from(document.querySelectorAll('.edu-slide'));
            const dots   = Array.from(document.querySelectorAll('.edu-dot'));

            if (slides.length === 0) return;

            let current = 0;

            function updateSlides() {
                const total = slides.length;

                slides.forEach((slide, index) => {
                    slide.classList.remove('is-center', 'is-left', 'is-right', 'is-hidden');

                    if (index === current) {
                        slide.classList.add('is-center');
                    } else if (index === (current - 1 + total) % total) {
                        slide.classList.add('is-left');
                    } else if (index === (current + 1) % total) {
                        slide.classList.add('is-right');
                    } else {
                        slide.classList.add('is-hidden');
                    }
                });

                dots.forEach((dot, index) => {
                    dot.classList.toggle('is-active', index === current);
                });
            }

            // Inicializar
            updateSlides();

            // Auto-avance
            setInterval(() => {
                if (slides.length <= 1) return;
                current = (current + 1) % slides.length;
                updateSlides();
            }, 4000);

            // Click en dots
            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    const idx = parseInt(dot.getAttribute('data-index'), 10);
                    if (!isNaN(idx)) {
                        current = idx;
                        updateSlides();
                    }
                });
            });
        });
    </script>
        <!-- CONTACT PAGE -->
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

                <section class="contact-map-section">
                    <div class="contact-map glass">
                        <h2>Find Us</h2>
                        <div class="map-container">
                            <div class="map-placeholder">
                                <div class="map-placeholder-icon">🗺️</div>
                                <p><strong>Interactive Map Area</strong></p>
                                <p>123 Design Street</p>
                                <p>Creative District, CD 12345</p>
                                <p style="margin-top: 15px; font-size: 12px; opacity: 0.7;">
                                    Map integration can be added with<br>
                                    Google Maps, OpenStreetMap, or Mapbox
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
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
