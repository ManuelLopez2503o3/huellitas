<!DOCTYPE html>
<html lang="es">
<style>
    /* ====== CONTENEDOR GENERAL ====== */
.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px 140px;
    position: relative;
    z-index: 2;
}

/* ====== TARJETA DE LOGIN ====== */
.auth-container {
    width: 100%;
    max-width: 430px;
    padding: 35px 30px;
    border-radius: 24px;
    text-align: center;
    box-sizing: border-box;
}

/* ====== ENCABEZADO ====== */
.auth-header {
    margin-bottom: 28px;
}

.auth-logo {
    width: 95px;
    max-width: 100%;
    height: auto;
    margin-bottom: 16px;
}

.auth-header h1 {
    margin: 0;
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
}

.auth-header p {
    margin-top: 10px;
    margin-bottom: 0;
    font-size: 0.96rem;
    color: rgba(255, 255, 255, 0.85);
    line-height: 1.5;
}

/* ====== MENSAJES DE ERROR ====== */
.error-message {
    margin-bottom: 20px;
    padding: 14px 16px;
    border-radius: 14px;
    text-align: left;
    background: rgba(255, 77, 77, 0.14);
    border: 1px solid rgba(255, 77, 77, 0.30);
    color: #fff;
}

.error-message ul {
    margin: 0;
    padding-left: 20px;
}

.error-message li {
    margin-bottom: 4px;
    font-size: 0.93rem;
}

/* ====== FORMULARIO ====== */
.auth-form {
    text-align: left;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 0.94rem;
    font-weight: 600;
    color: #fff;
}

.form-group input {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.10);
    color: #fff;
    font-size: 0.98rem;
    outline: none;
    box-sizing: border-box;
    transition: all 0.25s ease;
}

.form-group input::placeholder {
    color: rgba(255, 255, 255, 0.65);
}

.form-group input:focus {
    border-color: rgba(255, 255, 255, 0.35);
    background: rgba(255, 255, 255, 0.14);
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.08);
}

/* ====== BOTÓN ====== */
.form-actions {
    margin-top: 24px;
}

.btn-login {
    width: 100%;
    padding: 14px 18px;
    border: none;
    border-radius: 14px;
    font-size: 1rem;
    font-weight: 700;
    color: #fff;
    cursor: pointer;
    transition: transform 0.2s ease, opacity 0.2s ease;
}

.btn-login:hover {
    transform: translateY(-2px);
    opacity: 0.95;
}

/* ====== ENLACES INFERIORES ====== */
.auth-links {
    margin-top: 22px;
    text-align: center;
}

.auth-links p {
    margin: 0 0 8px;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.85);
}

.register-link {
    font-size: 0.96rem;
    font-weight: 700;
    text-decoration: none;
    color: #fff;
    transition: opacity 0.2s ease;
}

.register-link:hover {
    opacity: 0.85;
    text-decoration: underline;
}

/* ====== FOOTER ====== */
#footer {
    width: 100%;
    padding: 20px;
    position: relative;
    z-index: 2;
    box-sizing: border-box;
}

.footer-box {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    border-radius: 20px;
    padding: 20px 24px;
    box-sizing: border-box;
}

.footer-content {
    text-align: center;
}

.footer-links {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 14px;
}

.footer-links a {
    text-decoration: none;
    color: #fff;
    font-size: 0.95rem;
    transition: opacity 0.2s ease;
}

.footer-links a:hover {
    opacity: 0.8;
}

.copyright {
    font-size: 0.9rem;
    line-height: 1.6;
    color: rgba(255, 255, 255, 0.88);
}

.copyright a {
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}

.copyright a:hover {
    text-decoration: underline;
}

/* ====== RESPONSIVE ====== */
@media (max-width: 768px) {
    .login-page {
        padding: 30px 16px 130px;
    }

    .auth-container {
        max-width: 100%;
        padding: 28px 22px;
    }

    .auth-header h1 {
        font-size: 1.7rem;
    }

    .auth-header p {
        font-size: 0.92rem;
    }

    .footer-box {
        padding: 18px 16px;
    }

    .footer-links {
        gap: 12px;
    }
}
    </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Huellitas</title>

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

    <!-- CONTENIDO PRINCIPAL -->
    <main class="login-page">
        <section class="auth-container glass">
            <div class="auth-header">
                <img 
                    src="{{ asset('images/logoHuellitas.png') }}" 
                    alt="Logo de Huellitas, una plataforma para la adopción responsable de perros"
                    class="auth-logo"
                >

                <h1>Iniciar Sesión</h1>
                <p>Accede a tu cuenta para continuar en Huellitas</p>
            </div>

            @if ($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="correo">Correo electrónico</label>
                    <input 
                        type="email" 
                        id="correo"
                        name="correo" 
                        placeholder="Ingresa tu correo electrónico"
                        value="{{ old('correo') }}" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="contrasena">Contraseña</label>
                    <input 
                        type="password" 
                        id="contrasena"
                        name="contrasena" 
                        placeholder="Ingresa tu contraseña" 
                        required
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-login">Entrar</button>
                </div>
            </form>

            <div class="auth-links">
                <p>¿No tienes cuenta?</p>
                <a href="{{ route('register') }}" class="register-link">Regístrate aquí</a>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <div id="footer">
        <div class="container">
            <footer class="glass footer-box">
                <div class="footer-content">
                    <div class="footer-links">
                        <a href="#about-us">Sobre Nosotros</a>
                        <a href="#privacy-policy">Política de Privacidad</a>
                        <a href="#terms-of-service">Términos de Servicio</a>
                        <a href="#xml-sitemap">Mapa del Sitio</a>
                        <a href="#contact">Contacto</a>
                    </div>

                    <div class="copyright">
                        &copy; 2025 Huellitas. Todos los derechos reservados. Desarrollado con tecnologías web modernas.
                        Diseño proporcionado por
                        <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</body>

</html>