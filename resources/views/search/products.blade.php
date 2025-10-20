@extends('layouts.app')
@section('title', 'Buscar Productos')
@section('content')
<div class="container mt-4">
    <h2>Buscar Productos</h2>
    <div class="card mb-4">
        <div class="card-body">
            <form id="searchProductsForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="query" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="query" placeholder="Nombre o descripción">
                    </div>
                    <div class="col-md-3">
                        <label for="productCategory" class="form-label">Categoría</label>
                        <select class="form-select" id="productCategory">
                            <option value="">Todas las categorías</option>
                            <!-- Se cargarán dinámicamente -->
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="minPrice" class="form-label">Precio Mínimo</label>
                        <input type="number" class="form-control" id="minPrice" placeholder="Min">
                    </div>
                    <div class="col-md-3">
                        <label for="maxPrice" class="form-label">Precio Máximo</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="maxPrice" placeholder="Max">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div id="productsSearchResults">
        <!-- Resultados de la búsqueda -->
    </div>
</div>
@endsection
@section('scripts')
<script>
const API_URL = 'https://chivimarket.arumasoft.com/api';

document.addEventListener('DOMContentLoaded', async function() {
    // Cargar categorías de productos
    try {
        const response = await fetch(`${API_URL}/product-categories`);
        const categories = await response.json();
        const categorySelect = document.getElementById('productCategory');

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
    document.getElementById('searchProductsForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const query = document.getElementById('query').value;
        const category = document.getElementById('productCategory').value;
        const minPrice = document.getElementById('minPrice').value;
        const maxPrice = document.getElementById('maxPrice').value;

        await searchProducts(query, category, minPrice, maxPrice);
    });
});

async function searchProducts(query, category, minPrice, maxPrice) {
    const params = new URLSearchParams();

    if (query) params.append('query', query);
    if (category) params.append('category', category);
    if (minPrice) params.append('min_price', minPrice);
    if (maxPrice) params.append('max_price', maxPrice);

    try {
        const response = await fetch(`${API_URL}/products/search?${params.toString()}`);
        const products = await response.json();
        displayProducts(products);
    } catch (error) {
        console.error('Error al buscar productos:', error);
        document.getElementById('productsSearchResults').innerHTML = '<div class="alert alert-danger">Error al buscar productos</div>';
    }
}

function displayProducts(products) {
    const container = document.getElementById('productsSearchResults');
    if (products.length === 0) {
        container.innerHTML = '<div class="alert alert-info">No se encontraron productos</div>';
        return;
    }

    let html = '<div class="row">';
    products.forEach(product => {
        html += `
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">${product.name}</h5>
                    <p class="card-text">${product.description || 'Sin descripción'}</p>
                    <p><strong>Precio:</strong> $${product.price}</p>
                    <p><strong>Stock:</strong> ${product.stock}</p>
                    <p><strong>Negocio:</strong> ${product.business.name}</p>
                    <a href="/products/${product.id}" class="btn btn-primary">Ver Producto</a>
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
