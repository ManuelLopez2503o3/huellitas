<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sobre Nosotros - Huellitas</title>

  <!-- Tus hojas globales -->
  <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
  <link rel="stylesheet" href="{{ asset('css/General.css') }}">

  
</head>

<body>
  <!-- Fondo animado existente -->
  <div class="bg-shapes">
    <div class="shape"></div><div class="shape"></div><div class="shape"></div>
    <div class="shape"></div><div class="shape"></div><div class="shape"></div>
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


  <!-- SOBRE NOSOTROS -->
  <main class="about-container">
    <section class="about-hero">
      <h1>Sobre Nosotros</h1>
      <p>
        En Huellitas, nuestra misión es ayudar a perros en situación de calle a encontrar un hogar lleno de amor y cuidados.
        Trabajamos con refugios, voluntarios y adoptantes para crear un futuro mejor para nuestros amigos peludos.
      </p>
    </section>

    <!-- Misión -->
    <section class="info-section">
      <div class="section-text">
        <h2>Nuestra Misión</h2>
        <p>
          Rescatamos perros en situación de calle, les brindamos atención médica y encontramos hogares seguros y amorosos.
          Trabajamos de forma constante para darles una segunda oportunidad y mejorar su calidad de vida.
        </p>
      </div>
      <div class="section-image">
        <img src="images/NM.jpeg" alt="Misión Huellitas: rescate y atención médica">
      </div>
    </section>

    <!-- Visión -->
    <section class="info-section reverse">
      <div class="section-text">
        <h2>Nuestra Visión</h2>
        <p>
          Construir una comunidad unida que impulse la adopción responsable y el bienestar animal, transformando
          la vida de los perros en situación de calle con el apoyo de refugios, voluntarios y adoptantes.
        </p>
      </div>
      <div class="section-image">
        <img src="images/NV.jpeg" alt="Visión Huellitas: comunidad de adopción responsable">
      </div>
    </section>

    <!-- Voluntariado -->
    <section class="info-section">
      <div class="section-text">
        <h2>Voluntariado</h2>
        <p>
          Súmate como voluntario: apoyo en rescates, campañas de adopción, difusión o donaciones.
          Tu participación acelera cada caso y multiplica el impacto.
        </p>
      </div>
      <div class="section-image">
        <img src="images/VDO.jpeg" alt="Voluntariado Huellitas en campañas de adopción">
      </div>
    </section>

    
  </main>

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
