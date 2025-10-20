@extends('layouts.app')
@section('title', 'Buscar Negocios')
@section('content')
<div class="container mt-4">
    <h2>Buscar Negocios</h2>
    <div class="card mb-4">
        <div class="card-body">
            <form id="searchBusinessesForm">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nombre del Negocio</label>
                        <input type="text" class="form-control" id="name" placeholder="Ej: Panadería La Esquina">
                    </div>
                    <div class="col-md-4">
                        <label for="category" class="form-label">Categoría</label>
                        <select class="form-select" id="category">
                            <option value="">Todas las categorías</option>
                            <!-- Se cargarán dinámicamente -->
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div id="searchResults">
        <!-- Resultados de la búsqueda -->
    </div>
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
        alert('Error al cargar las categorías de negocios');
    }

    // Manejar el envío del formulario de búsqueda
    document.getElementById('searchBusinessesForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const name = document.getElementById('name').value;
        const category = document.getElementById('category').value;

        await searchBusinesses(name, category);
    });
});

async function searchBusinesses(name, category) {
    const params = new URLSearchParams();

    if (name) params.append('name', name);
    if (category) params.append('category', category);

    try {
        const response = await fetch(`${API_URL}/businesses/search?${params.toString()}`);

        if (!response.ok) {
            const errorText = await response.text();
            console.error('Error en la respuesta:', errorText);
            throw new Error('Error al buscar negocios');
        }

        const businesses = await response.json();
        displayBusinesses(businesses);

    } catch (error) {
        console.error('Error al buscar negocios:', error);
        document.getElementById('searchResults').innerHTML = `
            <div class="alert alert-danger">
                Error al buscar negocios. Por favor, inténtalo de nuevo.
            </div>
        `;
    }
}


function displayBusinesses(businesses) {
    const container = document.getElementById('searchResults');

    if (!businesses || businesses.length === 0) {
        container.innerHTML = `
            <div class="alert alert-info">
                No se encontraron negocios con los criterios de búsqueda.
            </div>
        `;
        return;
    }

    let html = '<div class="row">';
    businesses.forEach(business => {
        html += `
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">${business.name}</h5>
                    <p class="card-text">${business.description || 'Sin descripción'}</p>
                    <p class="card-text">
                        <small class="text-muted">
                            <i class="bi bi-geo-alt"></i> ${business.address || 'Sin dirección'}
                        </small>
                    </p>
                    <p class="card-text">
                        <strong>Categorías:</strong>
                        ${business.categories && business.categories.length > 0
                            ? business.categories.map(c => c.name).join(', ')
                            : 'Sin categorías'}
                    </p>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="/business/${business.id}" class="btn btn-primary btn-sm">Ver detalles</a>
                </div>
            </div>
        </div>
        `;
    });
    html += '</div>';
    container.innerHTML = html;
}
</script>
@endsection
