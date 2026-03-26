<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil del Usuario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/General.css') }}">
    <link rel="stylesheet" href="{{ asset('css/templatemo-glossy-touch.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('js/carrusel.js') }}"></script>
    <script src="{{ asset('scripts.js') }}"></script>

    <style>
        .perfil-header {
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }

        .perfil-header img {
            border-radius: 50%;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 150px;
            height: 150px;
            object-fit: cover;
            margin-bottom: 15px;
        }

        .perfil-header h2 {
            font-size: 1.5rem;
            color: #ffffff;
            font-weight: 700;
            margin-top: 10px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.35);
        }

        .perfil-section {
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            width: 100%;
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .perfil-section .section-title {
            font-size: 1.5rem;
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
        }

        .perfil-container {
            padding: 30px;
            border-radius: 10px;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .user-info p {
            color: #f5f7fb;
            font-size: 1rem;
        }

        .user-info strong {
            color: #ffffff;
        }

        #map {
            height: 350px;
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
        }

        .map-search-box {
            width: 100%;
            margin-bottom: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            outline: none;
        }

        .modal-body input,
        .modal-body textarea,
        .modal-body select {
            width: 100%;
            margin-bottom: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            outline: none;
        }

        .modal-body textarea {
            min-height: 110px;
            resize: vertical;
        }

        .publicaciones-wrapper {
            width: 100%;
        }

        .publicaciones-row {
            --bs-gutter-x: 24px;
            --bs-gutter-y: 24px;
        }

        .publicaciones-row > div {
            display: flex;
        }

        .pet-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.14);
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            height: 100%;
            width: 100%;
            min-width: 0;
            display: flex;
            flex-direction: column;
            padding-bottom: 15px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .pet-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 30px rgba(0, 0, 0, 0.18);
        }

        .pet-card .card-img-top {
            width: 100%;
            height: 240px;
            object-fit: cover;
            display: block;
        }

        .pet-card .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #ffffff;
            margin: 16px 16px 8px 16px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.35);
            white-space: normal !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
        }

        .pet-card .card-text {
            margin: 0 16px 8px 16px;
            color: #f5f7fb;
            font-size: 1rem;
            line-height: 1.5;
            white-space: normal !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
        }

        .action-buttons {
            margin-top: auto;
            padding: 0 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }

        .action-buttons .btn-glass,
        .action-buttons button,
        .action-buttons form button {
            width: 100%;
            text-align: center;
        }

        .estado-texto {
            margin: 4px 0 0 0;
            font-size: 0.98rem;
            color: #ffffff;
        }

        .no-adoptante {
            color: #f3f4f6;
            margin: 0;
        }

        #direccion {
            background-color: #f8fafc;
        }

        .alert-success-custom {
            background: rgba(34, 197, 94, 0.16);
            color: #ecfdf5;
            border: 1px solid rgba(34, 197, 94, 0.35);
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }

        @media (max-width: 991.98px) {
            .perfil-container {
                max-width: 1000px;
            }

            .pet-card .card-img-top {
                height: 220px;
            }
        }

        @media (max-width: 767.98px) {
            .perfil-container {
                padding: 20px;
            }

            .pet-card .card-img-top {
                height: 220px;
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

    <div class="perfil-container">

        @if(session('status') === 'profile-updated')
            <div class="alert-success-custom">
                Perfil actualizado correctamente.
            </div>
        @endif

        <div class="perfil-header">
            <img
                src="{{
                    !empty($usuario->imagen)
                        ? (\Illuminate\Support\Str::startsWith($usuario->imagen, 'data:image')
                            ? $usuario->imagen
                            : 'data:image/jpeg;base64,' . $usuario->imagen)
                        : asset('images/user.png')
                }}"
                alt="Foto de perfil"
            >
            <h2>{{ $usuario->nombre }} {{ $usuario->apellidos ?? $usuario->apellido ?? '' }}</h2>
        </div>

        <div class="perfil-section user-info">
            <h3 class="section-title">Información Personal</h3>
            <p><strong>Teléfono:</strong> {{ $usuario->numero_tel ?? '55 1234 5678' }}</p>
            <p><strong>Correo:</strong> {{ $usuario->correo }}</p>
            <p><strong>Dirección:</strong> {{ $usuario->direccion ?? 'Ciudad de México' }}</p>
            <button class="btn-glass btn-glass-primary mt-2" data-bs-toggle="modal" data-bs-target="#modalEditarUsuario">
                Editar Perfil
            </button>
        </div>

        <div class="perfil-section">
            <h3 class="section-title">Mis Publicaciones</h3>

            <div class="d-flex justify-content-end mb-3">
                <button class="btn-glass btn-glass-primary" data-bs-toggle="modal" data-bs-target="#modalAgregarPerro">
                    Agregar Nuevo Perro
                </button>
            </div>

            <div class="publicaciones-wrapper">
                <div class="row publicaciones-row">
                    @foreach($perros as $perro)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card pet-card">
                            <img
                                src="{{ $perro->imagen ? (\Illuminate\Support\Str::startsWith($perro->imagen,'data:image') ? $perro->imagen : 'data:image/jpeg;base64,' . (is_resource($perro->imagen) ? base64_encode(stream_get_contents($perro->imagen)) : $perro->imagen)) : asset('images/default-dog.jpg') }}"
                                alt="{{ $perro->nombre }}"
                                class="card-img-top"
                            >

                            <h5 class="card-title">{{ $perro->nombre }}</h5>
                            <p class="card-text"><strong>Tamaño:</strong> {{ $perro->tamano }}</p>
                            <p class="card-text"><strong>Dirección:</strong> {{ $perro->direccion }}</p>

                            <div class="action-buttons">
                                <button
                                    class="btn-glass btn-glass-primary btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditarPerro"
                                    data-id="{{ $perro->id }}"
                                    data-nombre="{{ $perro->nombre }}"
                                    data-descripcion="{{ $perro->descripcion }}"
                                    data-tamano="{{ $perro->tamano }}"
                                    data-direccion="{{ $perro->direccion }}">
                                    Editar
                                </button>

                                <button
                                    class="btn-glass btn-glass-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEliminarPerro"
                                    data-id="{{ $perro->id }}">
                                    Eliminar
                                </button>

                                @if($perro->adopciones->isNotEmpty())
                                <button
                                    class="btn-glass btn-glass-info btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalPerfilAdoptante"
                                    data-nombre="{{ $perro->adopciones->first()->nombre_adoptante }}"
                                    data-apellido="{{ $perro->adopciones->first()->apellido_adoptante }}"
                                    data-correo="{{ $perro->adopciones->first()->email_adoptante }}"
                                    data-telefono="{{ $perro->adopciones->first()->telefono_adoptante }}"
                                    data-direccion="{{ $perro->adopciones->first()->direccion_adoptante }}"
                                    data-imagen="{{ $perro->adopciones->first()->imagen_adoptante ? 'data:image/jpeg;base64,' . $perro->adopciones->first()->imagen_adoptante : asset('images/default-user.png') }}">
                                    Ver perfil del adoptante
                                </button>
                                @else
                                <p class="no-adoptante">No hay adoptante aún.</p>
                                @endif

                                <p class="estado-texto"><strong>Estado:</strong> {{ $perro->estatus }}</p>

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
    </div>

    <!-- MODAL EDITAR PERFIL -->
    <div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-labelledby="modalEditarUsuarioLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditarUsuarioLabel">Editar Perfil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="text" name="nombre" value="{{ $usuario->nombre ?? '' }}" placeholder="Nombre" required>

                        <input type="text" name="apellidos" value="{{ $usuario->apellidos ?? $usuario->apellido ?? '' }}" placeholder="Apellidos" required>

                        <input type="email" name="correo" value="{{ $usuario->correo ?? '' }}" placeholder="Correo" required>

                        <input type="text" name="numero_tel" value="{{ $usuario->numero_tel ?? '' }}" placeholder="Teléfono">

                        <input type="file" name="imagen" accept="image/*">

                        <small class="text-muted d-block mt-2">
                            Si no seleccionas una nueva imagen, se conservará la actual.
                        </small>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-glass btn-glass-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-glass btn-glass-primary">Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL AGREGAR -->
    <div class="modal fade" id="modalAgregarPerro" tabindex="-1" aria-labelledby="modalAgregarPerroLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="formAgregarPerro" action="{{ route('perros.store') }}" method="POST" enctype="multipart/form-data">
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

                        <input type="text" id="buscarDireccion" class="map-search-box" placeholder="Buscar ubicación en el mapa">

                        <input type="text" name="direccion" id="direccion" placeholder="La dirección se llenará automáticamente" readonly required>

                        <div class="form-group">
                            <label for="map" class="mb-2">Seleccionar la ubicación del perro</label>
                            <div id="map"></div>
                            <small class="text-muted d-block mt-2">
                                Busca una dirección, haz clic en el mapa o arrastra el marcador.
                            </small>
                        </div>

                        <input type="hidden" name="lat" id="lat" value="19.4326">
                        <input type="hidden" name="lng" id="lng" value="-99.1332">
                        <input type="hidden" name="user_id" value="{{ $usuario->id ?? $usuario->id_usuario }}">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-glass btn-glass-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn-glass btn-glass-primary">Agregar Perro</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDITAR PERRO -->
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

    <!-- MODAL ELIMINAR -->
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

    <!-- MODAL ADOPTANTE -->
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
        AOS.init();

        let map = null;
        let marker = null;
        let geocoder = null;
        let searchBox = null;
        let mapaCargado = false;

        function obtenerComponente(components, tipo) {
            const componente = components.find(c => c.types.includes(tipo));
            return componente ? componente.long_name : '';
        }

        function construirDireccionCorta(result) {
            const components = result.address_components || [];

            const calle =
                obtenerComponente(components, 'route') ||
                obtenerComponente(components, 'premise') ||
                obtenerComponente(components, 'point_of_interest');

            const numero = obtenerComponente(components, 'street_number');
            const sublocalidad =
                obtenerComponente(components, 'sublocality_level_1') ||
                obtenerComponente(components, 'sublocality') ||
                obtenerComponente(components, 'neighborhood');

            const colonia =
                obtenerComponente(components, 'neighborhood') ||
                obtenerComponente(components, 'sublocality_level_1') ||
                obtenerComponente(components, 'sublocality');

            const localidad =
                obtenerComponente(components, 'locality') ||
                obtenerComponente(components, 'administrative_area_level_2');

            let parte1 = '';
            let parte2 = '';

            if (calle && numero) {
                parte1 = `${calle} ${numero}`;
            } else if (calle) {
                parte1 = calle;
            } else if (sublocalidad) {
                parte1 = sublocalidad;
            }

            if (colonia && localidad && colonia !== localidad) {
                parte2 = `${colonia}`;
            } else if (colonia) {
                parte2 = colonia;
            } else if (localidad) {
                parte2 = localidad;
            }

            return [parte1, parte2].filter(Boolean).join(', ');
        }

        function actualizarDireccion(lat, lng) {
            const direccionInput = document.getElementById('direccion');
            if (!direccionInput || !geocoder) return;

            geocoder.geocode({ location: { lat: lat, lng: lng } }, function(results, status) {
                if (status === "OK" && results.length > 0) {
                    let mejorResultado = results[0];

                    const resultadoMasUtil = results.find(r =>
                        r.types.includes('street_address') ||
                        r.types.includes('premise') ||
                        r.types.includes('route') ||
                        r.types.includes('subpremise') ||
                        r.types.includes('neighborhood')
                    );

                    if (resultadoMasUtil) {
                        mejorResultado = resultadoMasUtil;
                    }

                    const direccionCorta = construirDireccionCorta(mejorResultado);
                    direccionInput.value = direccionCorta || mejorResultado.formatted_address;
                } else {
                    direccionInput.value = lat + ", " + lng;
                }
            });
        }

        function inicializarBuscador() {
            const inputBusqueda = document.getElementById('buscarDireccion');
            if (!inputBusqueda || !map || typeof google === 'undefined') return;

            searchBox = new google.maps.places.SearchBox(inputBusqueda);

            map.addListener('bounds_changed', function() {
                searchBox.setBounds(map.getBounds());
            });

            searchBox.addListener('places_changed', function() {
                const places = searchBox.getPlaces();

                if (!places || places.length === 0) return;

                const place = places[0];

                if (!place.geometry || !place.geometry.location) return;

                const lat = place.geometry.location.lat();
                const lng = place.geometry.location.lng();
                const posicion = { lat: lat, lng: lng };

                map.setCenter(posicion);
                map.setZoom(17);
                marker.setPosition(posicion);

                document.getElementById('lat').value = lat;
                document.getElementById('lng').value = lng;

                if (place.formatted_address) {
                    const direccionInput = document.getElementById('direccion');
                    direccionInput.value = place.formatted_address;
                }

                actualizarDireccion(lat, lng);
            });
        }

        function initMap() {
            const latInput = document.getElementById('lat');
            const lngInput = document.getElementById('lng');
            const mapElement = document.getElementById('map');

            if (!latInput || !lngInput || !mapElement || typeof google === 'undefined') {
                return;
            }

            const ubicacionInicial = {
                lat: parseFloat(latInput.value) || 19.4326,
                lng: parseFloat(lngInput.value) || -99.1332
            };

            geocoder = new google.maps.Geocoder();

            map = new google.maps.Map(mapElement, {
                center: ubicacionInicial,
                zoom: 14
            });

            marker = new google.maps.Marker({
                position: ubicacionInicial,
                map: map,
                draggable: true
            });

            latInput.value = ubicacionInicial.lat;
            lngInput.value = ubicacionInicial.lng;

            actualizarDireccion(ubicacionInicial.lat, ubicacionInicial.lng);
            inicializarBuscador();

            marker.addListener('dragend', function () {
                const position = marker.getPosition();
                const lat = position.lat();
                const lng = position.lng();

                latInput.value = lat;
                lngInput.value = lng;
                actualizarDireccion(lat, lng);
            });

            map.addListener('click', function (event) {
                const lat = event.latLng.lat();
                const lng = event.latLng.lng();

                marker.setPosition({ lat: lat, lng: lng });
                latInput.value = lat;
                lngInput.value = lng;
                actualizarDireccion(lat, lng);
            });

            mapaCargado = true;
        }

        window.initMap = initMap;

        document.addEventListener('DOMContentLoaded', function () {
            const modalAgregarPerro = document.getElementById('modalAgregarPerro');
            const modalPerfil = document.getElementById('modalPerfilAdoptante');
            const modalEditar = document.getElementById('modalEditarPerro');
            const modalEliminar = document.getElementById('modalEliminarPerro');
            const formAgregarPerro = document.getElementById('formAgregarPerro');

            if (modalAgregarPerro) {
                modalAgregarPerro.addEventListener('shown.bs.modal', function () {
                    setTimeout(function () {
                        if (typeof google === 'undefined') return;

                        if (!mapaCargado) {
                            initMap();
                        } else {
                            google.maps.event.trigger(map, 'resize');

                            const lat = parseFloat(document.getElementById('lat').value) || 19.4326;
                            const lng = parseFloat(document.getElementById('lng').value) || -99.1332;
                            const posicion = { lat: lat, lng: lng };

                            map.setCenter(posicion);
                            marker.setPosition(posicion);
                            actualizarDireccion(lat, lng);
                        }
                    }, 300);
                });
            }

            if (formAgregarPerro) {
                formAgregarPerro.addEventListener('submit', function (e) {
                    const lat = document.getElementById('lat').value;
                    const lng = document.getElementById('lng').value;
                    const direccion = document.getElementById('direccion').value;

                    if (!lat || !lng || !direccion) {
                        e.preventDefault();
                        alert('Por favor selecciona una ubicación en el mapa.');
                    }
                });
            }

            if (modalPerfil) {
                modalPerfil.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;

                    document.getElementById('adoptanteNombre').textContent =
                        (button.getAttribute('data-nombre') || '') + ' ' + (button.getAttribute('data-apellido') || '');

                    document.getElementById('adoptanteCorreo').textContent =
                        'Correo: ' + (button.getAttribute('data-correo') || '');

                    document.getElementById('adoptanteTelefono').textContent =
                        'Teléfono: ' + (button.getAttribute('data-telefono') || '');

                    document.getElementById('adoptanteDireccion').textContent =
                        'Dirección: ' + (button.getAttribute('data-direccion') || '');

                    document.getElementById('adoptanteImagen').src =
                        button.getAttribute('data-imagen') || "{{ asset('images/default-user.png') }}";
                });
            }

            if (modalEditar) {
                modalEditar.addEventListener('show.bs.modal', function (event) {
                    const b = event.relatedTarget;
                    const id = b.getAttribute('data-id');

                    modalEditar.querySelector('#editNombre').value = b.getAttribute('data-nombre') || '';
                    modalEditar.querySelector('#editDescripcion').value = b.getAttribute('data-descripcion') || '';
                    modalEditar.querySelector('#editTamano').value = b.getAttribute('data-tamano') || 'mediano';
                    modalEditar.querySelector('#editDireccion').value = b.getAttribute('data-direccion') || '';
                    modalEditar.querySelector('#formEditarPerro').action = '/perros/' + id;
                });
            }

            if (modalEliminar) {
                modalEliminar.addEventListener('show.bs.modal', function (event) {
                    const id = event.relatedTarget.getAttribute('data-id');
                    modalEliminar.querySelector('#formEliminarPerro').action = '/perros/' + id;
                });
            }
        });
    </script>

    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBc0ayJ2DFtTAuAHyX4X6Dp9Q4ipYSJVPM&libraries=places&callback=initMap"></script>

</body>
</html>