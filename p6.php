<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa GeoJSON</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        body{
            margin:0;
            padding:0;
        }

        #map{
            width:100%;
            height:100vh;
        }

 @media(max-width:768px){

    .etiqueta-seccion{
        font-size:10px;
        font-weight:bold;
    }

}

        .etiqueta-seccion{
            background: transparent;
            border: none;
            box-shadow: none;
            color: #c51055;
            font-weight: bold;
            font-size: 14px;
            text-align: center;
        }
        .etiqueta-seccions{
            background: transparent;
            border: none;
            box-shadow: none;
            color: #10c51f;
            font-weight: bold;
            font-size: 14px;
            text-align: center;
        }

    </style>
</head>
<body>
<button onclick="window.print()">Generar PDF</button>

<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

// Crear mapa
var map = L.map('map').setView([19.1738, -96.1342], 12);

// Mapa base
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
}).addTo(map);



// =========================
// PRIMER GEOJSON
// =========================

fetch('secciones.geojson')
.then(response => response.json())
.then(data => {

    var geojsonLayer = L.geoJSON(data, {

        style: {
            color: '#bb0d81',
            weight: 2,
            fillColor: '#3388ff',
            fillOpacity: 0.0
        },

        onEachFeature: function(feature, layer){

            var centro = layer.getBounds().getCenter();

            var seccion = feature.properties.seccion || 'SIN SECCION';

            L.marker(centro, {
                icon: L.divIcon({
                    className: 'etiqueta-seccion',
                    html: seccion,
                    iconSize: [100, 20]
                })
            }).addTo(map);

        }

    }).addTo(map);

    map.fitBounds(geojsonLayer.getBounds());

});



// =========================
// SEGUNDO GEOJSON
// =========================

fetch('colonias.geojson')
.then(response => response.json())
.then(data => {

    L.geoJSON(data, {

        style: {
            color: '#009933',
            weight: 2,
            fillColor: '#00cc66',
            fillOpacity: 0.0
        },

        onEachFeature: function(feature, layer){

            var centro = layer.getBounds().getCenter();

            var nombre = feature.properties.nombre || 'SIN NOMBRE';

            L.marker(centro, {
                icon: L.divIcon({
                    className: 'etiqueta-seccions',
                    html: nombre,
                    iconSize: [120, 20]
                })
            }).addTo(map);

        }

    }).addTo(map);

});

</script>

</body>
</html>