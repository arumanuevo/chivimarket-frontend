@extends('layouts.app')
@section('title', 'Buscar Negocios')
@section('content')
<div class="container mt-4">
    <h2>Buscar Negocios</h2>
    <div class="card mb-4">
        <div class="card-body">
            <form id="searchBusinessesForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="name" class="form-label">Nombre del Negocio</label>
                        <input type="text" class="form-control" id="name">
                    </div>
                    <div class="col-md-4">
                        <label for="category" class="form-label">Categoría</label>
                        <select class="form-select" id="category">
                            <option value="">Todas las categorías</option>
                            <!-- Se cargarán dinámicamente -->
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="location" class="form-label">Ubicación (Radio en km)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="radius" placeholder="Radio" value="10">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div id="searchResults">
        <!-- Resultados de la búsqueda -->
    </div>
    <div id="map" style="height: 400px; margin-top: 20px;"></div>
</div>
@endsection
@section('scripts')
<script>
const API_URL = 'https://chivimarket.arumasoft.com/api';

document.addEventListener('DOMContentLoaded', async function() {
    // Cargar categorías de negocios
    try {
        const response = await fetch(`${API_URL}/business-categories`);
        const categories = await response.json();
        const categorySelect = document.getElementById('category');

        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name;
            categorySelect.appendChild(option);
        });
    } catch (error) {
        console.error('Error al cargar categorías:', error);
    }

    // Manejar el envío del formulario de búsqueda
    document.getElementById('searchBusinessesForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const name = document.getElementById('name').value;
        const category = document.getElementById('category').value;
        const radius = document.getElementById('radius').value;

        // Obtener ubicación del usuario
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(async function(position) {
                await searchBusinesses(name, category, position.coords.latitude, position.coords.longitude, radius);
            }, function(error) {
                console.error('Error al obtener la ubicación:', error);
                searchBusinesses(name, category, null, null, radius);
            });
        } else {
            searchBusinesses(name, category, null, null, radius);
        }
    });

    // Inicializar el mapa
    initMap();
});

async function searchBusinesses(name, category, lat, lng, radius) {
    const params = new URLSearchParams();

    if (name) params.append('name', name);
    if (category) params.append('category', category);
    if (lat && lng) {
        params.append('lat', lat);
        params.append('lng', lng);
        params.append('radius', radius * 1000); // Convertir km a metros
    }

    try {
        const response = await fetch(`${API_URL}/businesses/search?${params.toString()}`);
        const businesses = await response.json();
        displayBusinesses(businesses);

        // Mostrar negocios en el mapa
        if (lat && lng) {
            showBusinessesOnMap(businesses, lat, lng);
        }
    } catch (error) {
        console.error('Error al buscar negocios:', error);
        document.getElementById('searchResults').innerHTML = '<div class="alert alert-danger">Error al buscar negocios</div>';
    }
}

function displayBusinesses(businesses) {
    const container = document.getElementById('searchResults');
    if (businesses.length === 0) {
        container.innerHTML = '<div class="alert alert-info">No se encontraron negocios</div>';
        return;
    }

    let html = '<div class="row">';
    businesses.forEach(business => {
        html += `
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">${business.name}</h5>
                    <p class="card-text">${business.description || 'Sin descripción'}</p>
                    <p><strong>Dirección:</strong> ${business.address}</p>
                    <p><strong>Categorías:</strong> ${business.categories.map(c => c.name).join(', ')}</p>
                    <a href="/businesses/${business.id}" class="btn btn-primary">Ver Negocio</a>
                </div>
            </div>
        </div>
        `;
    });
    html += '</div>';
    container.innerHTML = html;
}

function initMap() {
    // Inicializar el mapa (puedes usar Leaflet.js o Google Maps)
    console.log('Mapa inicializado (implementación pendiente)');
}

function showBusinessesOnMap(businesses, lat, lng) {
    // Mostrar negocios en el mapa (implementación pendiente)
    console.log('Mostrando negocios en el mapa:', businesses);
}
</script>
@endsection
