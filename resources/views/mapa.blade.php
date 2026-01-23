<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mapa de Perros</title>

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>
        #map {
            height: 500px;
            width: 100%;
        }
    </style>
</head>
<body>

<h2>Ubicación de Perros</h2>
<div id="map"></div>

<script>
// Inicializar el mapa (Centro en CDMX por defecto)
var map = L.map('map').setView([19.4326, -99.1332], 12);

// Capa del mapa
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
}).addTo(map);

// Recorrer perros desde Laravel
@foreach($perros as $perro)

fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q={{ urlencode($perro->direccion) }}`)
    .then(res => res.json())
    .then(data => {
        if (data.length > 0) {

            let lat = data[0].lat;
            let lon = data[0].lon;

            // Crear el marcador
            L.marker([lat, lon]).addTo(map)
                .bindPopup("<strong>{{ $perro->nombre }}</strong><br>{{ $perro->direccion }}");
        } else {
            console.log("No se encontró la dirección: {{ $perro->direccion }}");
        }
    })
    .catch(error => console.log("Error geocoding:", error));

@endforeach

</script>

</body>
</html>