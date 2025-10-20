@extends('layouts.app')
@section('title', 'Detalle del Negocio')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detalle del Negocio</div>
                <div class="card-body" id="businessDetail">
                    <!-- Se cargará dinámicamente -->
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-header">Imágenes del Negocio</div>
                <div class="card-body">
                    <div id="businessImages" class="row">
                        <!-- Se cargarán dinámicamente -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Categorías</div>
                <div class="card-body" id="businessCategories">
                    <!-- Se cargarán dinámicamente -->
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-header">Productos</div>
                <div class="card-body" id="businessProducts">
                    <!-- Se cargarán dinámicamente -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
const API_URL = 'https://chivimarket.arumasoft.com/api';

document.addEventListener('DOMContentLoaded', async function() {
    const businessId = window.location.pathname.split('/').pop();

    try {
        // Cargar detalles del negocio
        const businessResponse = await fetch(`${API_URL}/businesses/${businessId}`);
        const business = await businessResponse.json();
        displayBusiness(business);

        // Cargar productos del negocio
        const productsResponse = await fetch(`${API_URL}/products/business/${businessId}`);
        const products = await productsResponse.json();
        displayProducts(products);

    } catch (error) {
        console.error('Error:', error);
        document.getElementById('businessDetail').innerHTML = '<div class="alert alert-danger">Error al cargar el negocio</div>';
    }
});

function displayBusiness(business) {
    const container = document.getElementById('businessDetail');
    const categoriesContainer = document.getElementById('businessCategories');

    container.innerHTML = `
        <h3>${business.name}</h3>
        <p>${business.description || 'Sin descripción'}</p>
        <p><strong>Dirección:</strong> ${business.address || 'Sin dirección'}</p>
        <p><strong>Teléfono:</strong> ${business.phone || 'No especificado'}</p>
        <p><strong>Email:</strong> ${business.email || 'No especificado'}</p>
        <p><strong>Sitio web:</strong> ${business.website ? `<a href="${business.website}" target="_blank">${business.website}</a>` : 'No especificado'}</p>
    `;

    if (business.categories && business.categories.length > 0) {
        let categoriesHtml = '<ul>';
        business.categories.forEach(category => {
            categoriesHtml += `<li>${category.name}</li>`;
        });
        categoriesHtml += '</ul>';
        categoriesContainer.innerHTML = categoriesHtml;
    } else {
        categoriesContainer.innerHTML = '<p>Sin categorías asignadas</p>';
    }
}

function displayProducts(products) {
    const container = document.getElementById('businessProducts');
    if (products.length === 0) {
        container.innerHTML = '<p>Este negocio no tiene productos registrados</p>';
        return;
    }

    let html = '<div class="list-group">';
    products.forEach(product => {
        html += `
        <a href="/products/${product.id}" class="list-group-item list-group-item-action">
            <div class="d-flex w-100 justify-content-between">
                <h5 class="mb-1">${product.name}</h5>
                <small>$${product.price}</small>
            </div>
            <p class="mb-1">${product.description || 'Sin descripción'}</p>
            <small>Stock: ${product.stock}</small>
        </a>
        `;
    });
    html += '</div>';
    container.innerHTML = html;
}
</script>
@endsection
