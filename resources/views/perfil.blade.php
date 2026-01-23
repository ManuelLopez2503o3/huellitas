<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil del Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>
    <script src="{{ asset('js/carrusel.js') }}"></script>
    <script src="scripts.js"></script>
<style>
    /* Estilo para el contenedor de la imagen y el nombre */
    .perfil-header {
        text-align: center;  /* Centra el texto dentro del contenedor */
        display: flex;
        flex-direction: column; /* Coloca los elementos (imagen y nombre) en columna */
        justify-content: center; /* Centra los elementos verticalmente */
        align-items: center; /* Centra los elementos horizontalmente */
        margin-bottom: 20px;
    }

    /* Estilo para la imagen de perfil */
    .perfil-header img {
        border-radius: 50%; /* Hace la imagen redonda */
         box-shadow: 0 0 15px rgba(0, 0, 0, 0.1); /* Sombra suave alrededor de la imagen */
        width: 150px;
        height: 150px;
        object-fit: cover; /* Ajusta la imagen para que cubra el círculo */
        margin-bottom: 15px; /* Espacio debajo de la imagen */
    }

    /* Estilo para el nombre del usuario */
    .perfil-header h2 {
        font-size: 1.5rem;
        color: #333;
        font-weight: 700;
        margin-top: 10px;
    }

    /* Estilo para las secciones de información */
    .perfil-section {
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }

    .perfil-section .section-title {
        font-size: 1.5rem;
        color: #030303ff;
        font-weight: 700;
        margin-bottom: 10px;
    }

    /* Estilo general del contenedor del perfil */
    .perfil-container {
        padding: 30px;
        border-radius: 10px;
        max-width: 900px;
        margin: 0 auto;
    }

    /* Estilos para el botón y panel de accesibilidad */
    #accesibilidad-btn {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #000;
        color: #ffffff;
        padding: 12px;
        border-radius: 50%;
        font-size: 22px;
        cursor: pointer;
        z-index: 99999;
    }

    #accesibilidad-panel {
        position: fixed;
        bottom: 70px;
        right: 20px;
        background: rgb(0, 0, 0);
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
        display: none;
        z-index: 99999;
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

    <div class="perfil-container">
        <!-- Header -->
        <div class="perfil-header">
            <img src="{{ $usuario->imagen ? 'data:image/jpeg;base64,' . $usuario->imagen : asset('images/default-user.png') }}" alt="Foto de perfil">
            <h2>{{ $usuario->nombre }} {{ $usuario->apellido }}</h2>
        </div>

        <!-- Info Personal (cristal) -->
        <div class="perfil-section user-info">
            <h3 class="section-title">Información Personal</h3>
            <p><strong>Teléfono:</strong> {{ $usuario->numero_tel ?? '55 1234 5678' }}</p>
            <p><strong>Correo:</strong> {{ $usuario->correo }}</p>
            <p><strong>Dirección:</strong> {{ $usuario->direccion ?? 'Ciudad de México' }}</p>
            <button class="btn-glass btn-glass-primary mt-2" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario">Editar Perfil</button>
        </div>

        <!-- Publicaciones -->
        <div class="perfil-section">
            <h3 class="section-title">Mis Publicaciones</h3>

            <div class="d-flex justify-content-end mb-3">
                <button class="btn-glass btn-glass-primary" data-bs-toggle="modal" data-bs-target="#modalAgregarPerro">Agregar Nuevo Perro</button>
            </div>

            <div class="row">
                @foreach($perros as $perro)
                <div class="col-md-4 mb-4">
                    <div class="card pet-card">
                        <img src="{{ $perro->imagen ? (Str::startsWith($perro->imagen,'data:image') ? $perro->imagen : 'data:image/jpeg;base64,' . (is_resource($perro->imagen) ? base64_encode(stream_get_contents($perro->imagen)) : $perro->imagen)) : asset('images/default-dog.jpg') }}"
                            alt="{{ $perro->nombre }}" class="card-img-top">
                        <h5 class="card-title">{{ $perro->nombre }}</h5>
                        <p class="card-text text-muted">Tamaño: {{ $perro->tamano }}</p>
                        <p class="card-text">Dirección: {{ $perro->direccion }}</p>

                        <div class="action-buttons">
                            <button class="btn-glass btn-glass-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditarPerro"
                                data-id="{{ $perro->id }}" data-nombre="{{ $perro->nombre }}" data-descripcion="{{ $perro->descripcion }}"
                                data-tamano="{{ $perro->tamano }}" data-direccion="{{ $perro->direccion }}">
                                Editar
                            </button>

                            <button class="btn-glass btn-glass-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalEliminarPerro"
                                data-id="{{ $perro->id }}">
                                Eliminar
                            </button>

                            <!-- Botón para mostrar el perfil del adoptante -->
                            @if($perro->adopciones->isNotEmpty())
                            <button class="btn-glass btn-glass-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalPerfilAdoptante"
                                data-nombre="{{ $perro->adopciones->first()->nombre_adoptante }}" data-apellido="{{ $perro->adopciones->first()->apellido_adoptante }}"
                                data-correo="{{ $perro->adopciones->first()->email_adoptante }}" data-telefono="{{ $perro->adopciones->first()->telefono_adoptante }}"
                                data-direccion="{{ $perro->adopciones->first()->direccion_adoptante }}"
                                data-imagen="{{ $perro->adopciones->first()->imagen_adoptante ? 'data:image/jpeg;base64,' . $perro->adopciones->first()->imagen_adoptante : asset('images/default-user.png') }}">
                                Ver perfil del adoptante
                            </button>
                            @else
                            <p>No hay adoptante aún.</p>
                            @endif

                            <p class="mt-2 mb-2"><strong>Estado:</strong> {{ $perro->estatus }}</p>

                            <form action="{{ route('perros.estatus', $perro->id) }}" method="POST" class="mt-1">
                                @csrf
                                @method('PUT')
                                @if($perro->estatus == 'disponible')
                                <input type="hidden" name="estatus" value="adoptado">
                                <button type="submit" class="btn-glass btn-glass-success btn-sm">Marcar como Adoptado</button>
                                @else
                                <input type="hidden" name="estatus" value="disponible">
                                <button type="submit" class="btn-glass btn-glass-secondary btn-sm">Marcar como Disponible</button>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ====== Modales ====== -->

     <!-- Agregar Perro -->
<div class="modal fade" id="modalAgregarPerro" tabindex="-1" aria-labelledby="modalAgregarPerroLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('perros.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAgregarPerroLabel">Agregar Nuevo Perro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="nombre" placeholder="Nombre" required>
                    <textarea name="descripcion" placeholder="Descripción" required></textarea>
                    <input type="file" name="imagen" required>
                    <select name="tamano" required>
                        <option value="pequeño">Pequeño</option>
                        <option value="mediano" selected>Mediano</option>
                        <option value="grande">Grande</option>
                    </select>
                    <input type="text" name="direccion" placeholder="Dirección" required>

                    <!-- Contenedor para el mapa -->
                    <div class="form-group">
                        <label for="map">Seleccionar la ubicación del perro</label>
                        <div id="map" style="height: 300px; width: 100%;"></div>
                    </div>

                    <!-- Campos ocultos para guardar las coordenadas -->
                    <input type="hidden" name="lat" id="lat" value="">
                    <input type="hidden" name="lng" id="lng" value="">

                    <input type="hidden" name="user_id" value="{{ $usuario->id }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-glass btn-glass-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-glass btn-glass-primary">Agregar Perro</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function initMap() {
        var map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: 19.4326, lng: -99.1332 }, // Ubicación inicial por defecto
            zoom: 14
        });

        var marker = new google.maps.Marker({
            map: map,
            draggable: true, // Habilitar arrastre del marcador
            position: map.getCenter() // Coloca el marcador en el centro inicial
        });

        // Actualiza los valores de latitud y longitud cuando el marcador se mueve
        google.maps.event.addListener(marker, 'dragend', function () {
            var lat = marker.getPosition().lat();
            var lng = marker.getPosition().lng();
            document.getElementById('lat').value = lat;
            document.getElementById('lng').value = lng;
        });
    }

    // Inicializa el mapa cuando se carga la página
    google.maps.event.addDomListener(window, 'load', initMap);
</script>

<script  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBc0ayJ2DFtTAuAHyX4X6Dp9Q4ipYSJVPM&callback=initMap">  async defer></script>


    <!-- Editar Perro -->
    <div class="modal fade" id="modalEditarPerro" tabindex="-1" aria-labelledby="modalEditarPerroLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarPerro" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditarPerroLabel">Editar Perro</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="nombre" id="editNombre" required>
                        <textarea name="descripcion" id="editDescripcion" required></textarea>
                        <input type="file" name="imagen">
                        <select name="tamano" id="editTamano" required>
                            <option value="pequeño">Pequeño</option>
                            <option value="mediano">Mediano</option>
                            <option value="grande">Grande</option>
                        </select>
                        <input type="text" name="direccion" id="editDireccion" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-glass btn-glass-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-glass btn-glass-primary">Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Eliminar Perro -->
    <div class="modal fade" id="modalEliminarPerro" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEliminarPerro" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Eliminar Perro</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0" style="color:#111827;font-weight:700">¿Estás seguro de eliminar este perro?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-glass btn-glass-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-glass btn-glass-danger">Eliminar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Perfil Adoptante -->
    <div class="modal fade" id="modalPerfilAdoptante" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Perfil del Adoptante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="adoptanteImagen" src="" alt="Foto de adoptante" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover; border: 3px solid #d4a373;">
                    <h5 id="adoptanteNombre"></h5>
                    <p id="adoptanteCorreo"></p>
                    <p id="adoptanteTelefono"></p>
                    <p id="adoptanteDireccion"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-glass btn-glass-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Perfil adoptante (relleno dinámico)
        var modalPerfil = document.getElementById('modalPerfilAdoptante');
        if (modalPerfil) {
            modalPerfil.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                document.getElementById('adoptanteNombre').textContent =
                    (button.getAttribute('data-nombre') || '') + ' ' + (button.getAttribute('data-apellido') || '');
                document.getElementById('adoptanteCorreo').textContent = 'Correo: ' + (button.getAttribute('data-correo') || '');
                document.getElementById('adoptanteTelefono').textContent = 'Teléfono: ' + (button.getAttribute('data-telefono') || '');
                document.getElementById('adoptanteDireccion').textContent = 'Dirección: ' + (button.getAttribute('data-direccion') || '');
                document.getElementById('adoptanteImagen').src = button.getAttribute('data-imagen') || '{{ asset('images/default-user.png') }}';
            });
        }

        // Editar Perro (carga de datos + action)
        var modalEditar = document.getElementById('modalEditarPerro');
        if (modalEditar) {
            modalEditar.addEventListener('show.bs.modal', function (event) {
                var b = event.relatedTarget;
                var id = b.getAttribute('data-id');
                modalEditar.querySelector('#editNombre').value = b.getAttribute('data-nombre') || '';
                modalEditar.querySelector('#editDescripcion').value = b.getAttribute('data-descripcion') || '';
                modalEditar.querySelector('#editTamano').value = b.getAttribute('data-tamano') || 'mediano';
                modalEditar.querySelector('#editDireccion').value = b.getAttribute('data-direccion') || '';
                modalEditar.querySelector('#formEditarPerro').action = '/perros/' + id;
            });
        }

        // Eliminar Perro (set action)
        var modalEliminar = document.getElementById('modalEliminarPerro');
        if (modalEliminar) {
            modalEliminar.addEventListener('show.bs.modal', function (event) {
                var id = event.relatedTarget.getAttribute('data-id');
                modalEliminar.querySelector('#formEliminarPerro').action = '/perros/' + id;
            });
        }
    </script>
</body>

</html>