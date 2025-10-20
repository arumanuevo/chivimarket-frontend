@extends('layouts.app')
@section('title', 'Crear Negocio')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Crear Nuevo Negocio</div>
            <div class="card-body">
                <form id="createBusinessForm">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre del Negocio</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control" id="description" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="address" required>
                        <div id="address-suggestions" class="list-group" style="display: none; position: absolute; z-index: 1000; width: 100%;"></div>
                    </div>

                    <div class="mb-3">
                        <label for="latitude" class="form-label">Latitud</label>
                        <input type="text" class="form-control" id="latitude" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="longitude" class="form-label">Longitud</label>
                        <input type="text" class="form-control" id="longitude" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="categories" class="form-label">Categorías</label>
                        <select class="form-select" id="categories" multiple required>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ubicación en el Mapa</label>
                        <div id="map" style="height: 400px; width: 100%;"></div>
                    </div>
                    <button type="submit" class="btn btn-primary">Crear Negocio</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
const API_URL = 'https://chivimarket.arumasoft.com/api';
let map;
let marker;

// Inicializar el mapa de OpenLayers
function initMap() {
    map = new ol.Map({
        target: 'map',
        layers: [
            new ol.layer.Tile({
                source: new ol.source.OSM()
            })
        ],
        view: new ol.View({
            center: ol.proj.fromLonLat([-60.0, -35.0]),
            zoom: 12
        })
    });

    marker = new ol.Feature({
        geometry: new ol.geom.Point(ol.proj.fromLonLat([-60.0, -35.0]))
    });
    const markerStyle = new ol.style.Style({
        image: new ol.style.Icon({
            anchor: [0.5, 1],
            src: 'https://openlayers.org/en/latest/examples/data/icon.png'
        })
    });
    marker.setStyle(markerStyle);
    const vectorSource = new ol.source.Vector({ features: [marker] });
    const vectorLayer = new ol.layer.Vector({ source: vectorSource });
    map.addLayer(vectorLayer);

    map.on('click', function(evt) {
        const coord = ol.proj.toLonLat(evt.coordinate);
        document.getElementById('latitude').value = coord[1].toFixed(6);
        document.getElementById('longitude').value = coord[0].toFixed(6);
        marker.getGeometry().setCoordinates(evt.coordinate);
    });
}

// Autocompletado de direcciones
document.getElementById('address').addEventListener('input', async function() {
    const input = this.value.trim();
    const suggestionsContainer = document.getElementById('address-suggestions');

    if (input.length < 3) {
        suggestionsContainer.style.display = 'none';
        return;
    }

    try {
        const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(input)}&limit=5`);
        const data = await response.json();

        if (data.length > 0) {
            suggestionsContainer.innerHTML = '';
            data.forEach(item => {
                const suggestion = document.createElement('div');
                suggestion.className = 'list-group-item list-group-item-action';
                suggestion.textContent = item.display_name;
                suggestion.addEventListener('click', () => {
                    document.getElementById('address').value = item.display_name;
                    document.getElementById('latitude').value = item.lat;
                    document.getElementById('longitude').value = item.lon;
                    suggestionsContainer.style.display = 'none';

                    const newCoord = ol.proj.fromLonLat([parseFloat(item.lon), parseFloat(item.lat)]);
                    marker.getGeometry().setCoordinates(newCoord);
                    map.getView().setCenter(newCoord);
                    map.getView().setZoom(16);
                });
                suggestionsContainer.appendChild(suggestion);
            });
            suggestionsContainer.style.display = 'block';
        } else {
            suggestionsContainer.style.display = 'none';
        }
    } catch (error) {
        console.error('Error al buscar direcciones:', error);
        suggestionsContainer.style.display = 'none';
    }
});

// Ocultar sugerencias al hacer clic fuera
document.addEventListener('click', function(e) {
    if (e.target.id !== 'address') {
        document.getElementById('address-suggestions').style.display = 'none';
    }
});

// Cargar categorías al cargar la página
async function loadCategories() {
    try {
        const response = await fetch(`${API_URL}/business-categories`);
        const categories = await response.json();
        const select = document.getElementById('categories');
        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name;
            select.appendChild(option);
        });
    } catch (error) {
        console.error('Error al cargar categorías:', error);
        alert('Error al cargar categorías');
    }
}

// Manejar el envío del formulario
document.getElementById('createBusinessForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const token = localStorage.getItem('token');
    if (!token) {
        window.location.href = '/login';
        return;
    }

    const name = document.getElementById('name').value;
    const description = document.getElementById('description').value;
    const address = document.getElementById('address').value;
    const latitude = document.getElementById('latitude').value;
    const longitude = document.getElementById('longitude').value;
    const categories = Array.from(document.getElementById('categories').selectedOptions).map(option => option.value);

    try {
        const response = await fetch(`${API_URL}/businesses`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ name, description, address, latitude, longitude, categories })
        });

        const data = await response.json();
        if (response.ok) {
            alert('Negocio creado con éxito');
            window.location.href = '/businesses';
        } else {
            alert(data.message || 'Error al crear el negocio');
        }
    } catch (error) {
        console.error('Error al crear negocio:', error);
        alert('Error de conexión');
    }
});

// Inicializar el mapa y cargar categorías al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    initMap();
    loadCategories();
});
</script>
@endsection





