<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huellitas - Contenido Educativo</title>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
    <script src="{{ asset('scripts.js') }}"></script>

    <style>
        .edu-page {
            position: relative;
            z-index: 2;
            max-width: 1250px;
            margin: 0 auto;
            padding: 40px 20px 70px;
        }

        .edu-hero {
            text-align: center;
            margin-top: 40px;
            margin-bottom: 35px;
        }

        .edu-hero h1 {
            font-size: 2.8rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #f9fafb;
            margin-bottom: 12px;
        }

        .edu-hero p {
            max-width: 900px;
            margin: 0 auto;
            color: #e5e7eb;
            font-size: 1rem;
            line-height: 1.7;
        }

        .edu-section {
            margin-top: 28px;
        }

        .edu-glass-box {
            background: rgba(164, 119, 170, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.28);
            padding: 28px;
        }

        .edu-section-title {
            text-align: center;
            color: #f9fafb;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .edu-section-subtitle {
            text-align: center;
            color: #e5e7eb;
            font-size: 0.98rem;
            max-width: 850px;
            margin: 0 auto 24px;
            line-height: 1.7;
        }

        /* Intro cards */
        .edu-intro-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 24px;
        }

        .edu-info-card {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 20px;
            padding: 22px;
            color: #f9fafb;
            box-shadow: 0 16px 35px rgba(0,0,0,0.18);
        }

        .edu-info-card .icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .edu-info-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #ffffff;
        }

        .edu-info-card p {
            color: #e5e7eb;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        /* Carrusel */
        .edu-carousel-wrapper {
            margin-top: 20px;
        }

        .edu-carousel {
            position: relative;
            width: 100%;
            height: 440px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: visible;
            margin-top: 0;
        }

        .edu-slide {
            position: absolute;
            width: min(430px, 90%);
            transition:
                transform 0.5s ease,
                opacity 0.5s ease,
                filter 0.5s ease,
                z-index 0.5s ease;
            opacity: 0;
            pointer-events: none;
        }

        .edu-slide .card {
            width: 100%;
            border-radius: 22px;
            overflow: hidden;
            background: rgba(164, 119, 170, 0.96);
            border: 1px solid rgba(148, 163, 184, 0.45);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            display: flex;
            flex-direction: column;
        }

        .card-img-top {
            width: 100%;
            height: 260px;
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
            opacity: 0.92;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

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

        .edu-empty {
            text-align: center;
            margin-top: 40px;
            color: #f9fafb;
            font-size: 1rem;
        }

        /* Categorías */
        .edu-category-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .edu-category-card {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 18px;
            padding: 20px;
            text-align: center;
            color: white;
        }

        .edu-category-card .icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .edu-category-card h4 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .edu-category-card p {
            font-size: 0.9rem;
            color: #e5e7eb;
            line-height: 1.5;
        }

        /* Beneficios */
        .edu-benefits-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .edu-benefit-card {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 20px;
            padding: 22px;
            color: white;
        }

        .edu-benefit-card h4 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .edu-benefit-card p {
            color: #e5e7eb;
            line-height: 1.6;
        }

        /* Consejos */
        .edu-tips-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .edu-tip-item {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 16px;
            padding: 18px;
            color: #f9fafb;
        }

        .edu-tip-item strong {
            display: block;
            margin-bottom: 6px;
            color: #fff;
        }

        /* CTA */
        .edu-cta {
            text-align: center;
            padding: 35px 24px;
        }

        .edu-cta h2 {
            color: #f9fafb;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .edu-cta p {
            max-width: 800px;
            margin: 0 auto 20px;
            color: #e5e7eb;
            line-height: 1.7;
        }

        .edu-cta-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .edu-btn {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.25s ease;
        }

        .edu-btn.primary {
            background: linear-gradient(135deg, #facc15, #eab308);
            color: #1f2937;
        }

        .edu-btn.secondary {
            background: rgba(255,255,255,0.16);
            color: white;
            border: 1px solid rgba(255,255,255,0.15);
        }

        .edu-btn:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 992px) {
            .edu-intro-grid,
            .edu-category-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .edu-benefits-grid,
            .edu-tips-list {
                grid-template-columns: 1fr;
            }

            .edu-slide.is-left {
                transform: translateX(-240px) scale(0.84);
            }

            .edu-slide.is-right {
                transform: translateX(240px) scale(0.84);
            }
        }

        @media (max-width: 600px) {
            .edu-page {
                padding: 20px 14px 50px;
            }

            .edu-hero h1 {
                font-size: 2rem;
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

            .edu-intro-grid,
            .edu-category-grid {
                grid-template-columns: 1fr;
            }

            .edu-section-title {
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
    </div>

    <!-- HEADER -->
    <header>
        <div class="container">
            <nav class="glass">
                <div class="logo" onclick="showPage('home')">
                    <div class="logo-icon">
                        <img src="{{ asset('images/logoHuellitas.png') }}" alt="Logo">
                    </div>
                </div>

                <div class="nav-links">
                    <a href="{{ route('home') }}">Inicio</a>
                    <a href="{{ route('sobreNosotros') }}">Sobre Nosotros</a>
                    <a href="{{ route('adoptar') }}">Adoptar</a>
                    <a href="{{ route('contenidoEducativo') }}">Contenido Educativo</a>

                    @auth('usuario')
                        @php
                            $usuario = Auth::guard('usuario')->user();
                        @endphp

                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="nav-link-btn">Cerrar Sesión</button>
                        </form>

                        <a href="{{ route('perfil') }}">
                            <img src="{{ $usuario->imagen_base64 }}" 
                                 alt="Foto de perfil"
                                 width="40" height="40"
                                 style="border-radius: 50%; object-fit: cover; margin-left: 10px; cursor: pointer; transition: transform 0.2s;"
                                 onmouseover="this.style.transform='scale(1.1)'"
                                 onmouseout="this.style.transform='scale(1)'">
                        </a>
                    @endauth

                    @guest('usuario')
                        <a href="{{ route('login') }}">Iniciar Sesión</a>
                    @endguest
                </div>
            </nav>
        </div>
    </header>

    <div class="edu-page">
        <section class="edu-hero" data-aos="fade-up">
            <h1>Contenido Educativo</h1>
            <p>
                En Huellitas creemos que la adopción responsable comienza con la información. 
                Aquí encontrarás recursos útiles sobre bienestar animal, cuidados básicos, salud preventiva,
                educación canina y consejos para crear un entorno seguro y amoroso para cada mascota.
            </p>
        </section>

        <section class="edu-section" data-aos="fade-up">
            <div class="edu-glass-box">
                <h2 class="edu-section-title">¿Qué encontrarás aquí?</h2>
                <p class="edu-section-subtitle">
                    Este espacio fue pensado para ayudarte a comprender mejor las necesidades de los perros, 
                    promover la tenencia responsable y fortalecer el vínculo entre las mascotas y las personas que cuidan de ellas.
                </p>

                <div class="edu-intro-grid">
                    <div class="edu-info-card">
                        <div class="icon">🐶</div>
                        <h3>Bienestar animal</h3>
                        <p>Aprende la importancia de brindar alimento, atención veterinaria, higiene, ejercicio y un entorno digno para cada perro.</p>
                    </div>

                    <div class="edu-info-card">
                        <div class="icon">🏥</div>
                        <h3>Prevención y salud</h3>
                        <p>Encuentra orientación básica sobre vacunación, desparasitación, esterilización y señales de alerta para actuar a tiempo.</p>
                    </div>

                    <div class="edu-info-card">
                        <div class="icon">🏡</div>
                        <h3>Adopción responsable</h3>
                        <p>Descubre recomendaciones para preparar tu hogar, adaptar rutinas y construir una convivencia sana y segura con tu nueva mascota.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="edu-section" data-aos="zoom-in-up">
            <div class="edu-glass-box edu-carousel-wrapper">
                <h2 class="edu-section-title">Recursos destacados</h2>
                <p class="edu-section-subtitle">
                    Explora artículos e información importante para mejorar el cuidado, la convivencia y la protección de los perros.
                </p>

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

                    <div class="edu-dots" id="eduDots">
                        @foreach($contenidos as $index => $contenido)
                            <div class="edu-dot" data-index="{{ $index }}"></div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="edu-section" data-aos="fade-up">
            <div class="edu-glass-box">
                <h2 class="edu-section-title">Temas de aprendizaje</h2>
                <p class="edu-section-subtitle">
                    Estos son algunos de los temas clave que forman parte de una cultura de protección y cuidado responsable.
                </p>

                <div class="edu-category-grid">
                    <div class="edu-category-card">
                        <div class="icon">🍽️</div>
                        <h4>Alimentación</h4>
                        <p>Cómo elegir una alimentación adecuada según edad, tamaño y necesidades del perro.</p>
                    </div>

                    <div class="edu-category-card">
                        <div class="icon">🩺</div>
                        <h4>Salud preventiva</h4>
                        <p>Vacunas, desparasitación y controles básicos para prevenir enfermedades comunes.</p>
                    </div>

                    <div class="edu-category-card">
                        <div class="icon">🎾</div>
                        <h4>Ejercicio y juego</h4>
                        <p>La actividad física y la estimulación mental son esenciales para un perro equilibrado.</p>
                    </div>

                    <div class="edu-category-card">
                        <div class="icon">🛏️</div>
                        <h4>Adaptación al hogar</h4>
                        <p>Consejos para recibir a una nueva mascota y ayudarla a sentirse segura en su nuevo entorno.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="edu-section" data-aos="fade-up">
            <div class="edu-glass-box">
                <h2 class="edu-section-title">¿Por qué es importante aprender?</h2>
                <p class="edu-section-subtitle">
                    La información correcta ayuda a reducir el abandono, mejora la convivencia y fortalece el bienestar de cada mascota.
                </p>

                <div class="edu-benefits-grid">
                    <div class="edu-benefit-card">
                        <h4>Promueve una adopción consciente</h4>
                        <p>Entender las responsabilidades reales de tener un perro ayuda a tomar decisiones más responsables y duraderas.</p>
                    </div>

                    <div class="edu-benefit-card">
                        <h4>Previene problemas de salud y conducta</h4>
                        <p>La educación adecuada permite identificar señales tempranas y atender mejor las necesidades físicas y emocionales del perro.</p>
                    </div>

                    <div class="edu-benefit-card">
                        <h4>Fortalece el vínculo humano-animal</h4>
                        <p>Cuando conocemos mejor a nuestras mascotas, construimos relaciones basadas en respeto, paciencia y confianza.</p>
                    </div>

                    <div class="edu-benefit-card">
                        <h4>Impulsa una comunidad más responsable</h4>
                        <p>Compartir conocimiento genera empatía y ayuda a crear entornos más seguros para los animales y sus familias.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="edu-section" data-aos="fade-up">
            <div class="edu-glass-box">
                <h2 class="edu-section-title">Consejos rápidos</h2>
                <p class="edu-section-subtitle">
                    Pequeñas acciones diarias pueden hacer una gran diferencia en la calidad de vida de una mascota.
                </p>

                <div class="edu-tips-list">
                    <div class="edu-tip-item">
                        <strong>Establece rutinas</strong>
                        Los perros se sienten más seguros cuando tienen horarios regulares para comer, pasear y descansar.
                    </div>

                    <div class="edu-tip-item">
                        <strong>Consulta al veterinario</strong>
                        No esperes a que exista una urgencia; los chequeos preventivos son clave para una vida más saludable.
                    </div>

                    <div class="edu-tip-item">
                        <strong>Brinda tiempo y paciencia</strong>
                        Especialmente en adopciones recientes, cada perro necesita su propio ritmo para adaptarse y confiar.
                    </div>

                    <div class="edu-tip-item">
                        <strong>Evita castigos agresivos</strong>
                        La educación basada en respeto y refuerzo positivo genera mejores resultados y menos estrés.
                    </div>
                </div>
            </div>
        </section>

        <section class="edu-section" data-aos="zoom-in">
            <div class="edu-glass-box edu-cta">
                <h2>Sigamos aprendiendo juntos</h2>
                <p>
                    La educación también salva vidas. Mientras más informadas estén las personas, mayores serán las oportunidades
                    de construir hogares responsables, prevenir el abandono y mejorar el bienestar de los perros.
                </p>

                <div class="edu-cta-buttons">
                    <a href="{{ route('adoptar') }}" class="edu-btn primary">Ver mascotas en adopción</a>
                    <a href="{{ route('sobreNosotros') }}" class="edu-btn secondary">Conocer más sobre Huellitas</a>
                </div>
            </div>
        </section>
    </div>

    <script>
        AOS.init();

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

            updateSlides();

            setInterval(() => {
                if (slides.length <= 1) return;
                current = (current + 1) % slides.length;
                updateSlides();
            }, 4000);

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

    <!-- FOOTER -->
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