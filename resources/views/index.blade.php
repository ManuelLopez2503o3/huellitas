<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Huellitas</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- CSS principal del template -->
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">

    {{-- ESTILOS AGREGADOS PARA EL MAPA Y PARA LA TARJETA DEL PERRO --}}
    <style>
        /* Contenedor del mapa con estilo tipo glass */
        .map-container #map {
            height: 450px;
            width: 100%;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        .map-section,
        .contact-map-section {
            padding: 40px 0;
        }
        .contact-map {
            padding: 20px;
        }

        /* 🐾 NUEVO: Tarjeta del perro recomendado dentro del chat */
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
    </style>
</head>

<body>
    <!-- FONDO CON FORMAS -->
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

    <!-- HEADER -->
    <header>
        <div class="container">
            <nav class="glass">
                <div class="logo" onclick="showPage('home')">
                    <div class="logo-icon">
                        <img src="{{ asset('images/logoHuellitas.jpg') }}" alt="Logo de Huellitas, una plataforma para la adopción responsable de perros">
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

                        <!-- Botón Cerrar Sesión (mismo estilo que los links) -->
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="nav-link-btn" aria-label="Cerrar sesión">Cerrar Sesión</button>
                        </form>

                        <!-- Foto de perfil -->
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
                            <img src="images/huellitas.jpg" alt="Perro Rescatado esperando ser adoptado" />
                        </div>
                    </div>
                </section>

                <section class="features">
                    <div class="feature-card glass">
                        <div class="feature-icon">🏠</div>
                        <h3>Refugios para Perros</h3>
                        <p>Huellitas conecta a perros rescatados con refugios locales, proporcionando atención médica y cuidados básicos hasta encontrarles un hogar. La plataforma facilita la localización de refugios cercanos y su capacidad de acogida.</p>
                    </div>

                    <div class="feature-card glass">
                        <div class="feature-icon">🐾</div>
                        <h3>Adopción</h3>
                        <p>A través de Huellitas, las personas interesadas en adoptar pueden ver perfiles detallados de perros disponibles, fomentando una adopción consciente y responsable para asegurar su bienestar en su nuevo hogar.</p>
                    </div>

                    <div class="feature-card glass">
                        <div class="feature-icon">❤️</div>
                        <h3>Voluntariado</h3>
                        <p>La app permite que usuarios se registren como voluntarios, ofreciendo su ayuda en refugios o donando recursos para mejorar las condiciones de los perros en situación de calle. Así, construimos una comunidad activa comprometida con el rescate y cuidado animal.</p>
                    </div>
                </section>
                
                {{-- MAPA REUBICADO EN LA PÁGINA DE INICIO (#home) --}}
                <section class="map-section">
                    <div class="contact-map glass">
                        <h2>¡Encuéntranos Aquí!</h2>
                        <div class="map-container" style="position: relative; z-index: 50;">
                            <div id="map" aria-label="Mapa de ubicación de Huellitas"></div>
                        </div>
                    </div>
                </section>
                {{-- FIN DE MAPA REUBICADO --}}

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

    <!-- BURBUJA DEL CHAT -->
    <div id="chat-bubble" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; background-color: #2CAEDD; border-radius: 50%; display: flex; justify-content: center; align-items: center; color: #fff; font-size: 28px; cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.2); z-index: 1000;">💬</div>
    
    <!-- VENTANA DEL CHAT -->
    <div id="chat-window" style="position: fixed; bottom: 100px; right: 25px; width: 350px; max-width: 90%; height: 450px; background-color: #fff; border-radius: 15px; box-shadow: 0px 8px 20px rgba(0,0,0,0.3); display: none; flex-direction: column; overflow: hidden; z-index: 1000;">
        <div id="chat-header" style="background-color: #2CAEDD; color: white; padding: 15px; font-weight: bold; text-align: center; position: relative;">Chatbot Huellitas
            <button id="close-chat" style="position: absolute; top: 5px; right: 10px; background: transparent; border: none; color: white; font-size: 18px; cursor: pointer;">✖</button>
        </div>

        <div id="chat-messages" style="flex: 1; padding: 10px; overflow-y: auto; background-color: #f7f7f7; display: flex; flex-direction: column; gap: 5px;"></div>

        {{-- 🐾 NUEVO: Tarjeta del perro recomendado dentro del chat --}}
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

            // 🐾 NUEVO: nombre del usuario desde Laravel (si está logueado)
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

            // Abrir chat
            chatBubble.addEventListener('click', () => {
                chatWindow.style.display = 'flex';
                messageInput.focus();
            });

            // Cerrar chat
            closeChat.addEventListener('click', () => {
                chatWindow.style.display = 'none';
            });

            // Mostrar mensajes en el chat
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

            // Enviar mensaje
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
                        nombre_usuario: nombreUsuario // 🐾 NUEVO: se envía al backend
                    })
                })
                .then(response => response.json())
                .then(data => {
                    addMessage(data.chatbotReply || 'No hubo respuesta del chatbot.', 'bot');

                    // 🐾 NUEVO: si hay perro recomendado, llenamos la tarjeta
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

                        // Ruta a detalles del perro (ajusta si usas otra)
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
    
    {{-- MAPA --}}
    <script>
        function initMap() {
            console.log("INIT MAP SE EJECUTÓ (ESTILIZADO) ✔");

            const location = { lat: 19.4326, lng: -99.1332 };

            const map = new google.maps.Map(document.getElementById('map'), {
                zoom: 12,
                center: location,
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

            new google.maps.Marker({
                position: location,
                map: map,
                title: "Huellitas",
            });
        }
    </script>

    <script async
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBc0ayJ2DFtTAuAHyX4X6Dp9Q4ipYSJVPM&callback=initMap">
    </script>
</body>
</html>