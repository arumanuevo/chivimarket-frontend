@extends('layouts.app')
@section('title', 'Mis Productos')
@section('content')
<div class="row">
    <div class="col-md-12">
        <h2>Mis Productos</h2>
        <div class="card mt-4">
            <div class="card-header">Listado de Productos</div>
            <div class="card-body">
                <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Crear Nuevo Producto</a>
                <div id="productsList"></div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
const API_URL = 'https://chivimarket.arumasoft.com/api';

document.addEventListener('DOMContentLoaded', async function() {
    const token = localStorage.getItem('token');

    // Si no hay token, redirigir a login
    if (!token) {
        window.location.href = '/login';
        return;
    }

    try {
        // Obtener los negocios del usuario
        const businessesResponse = await fetch(`${API_URL}/businesses`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        if (!businessesResponse.ok) {
            throw new Error('No se pudieron cargar los negocios.');
        }

        const businesses = await businessesResponse.json();

        if (businesses.length === 0) {
            document.getElementById('productsList').innerHTML = '<p>No tienes negocios creados. <a href="/businesses/create">Crea uno primero</a>.</p>';
            return;
        }

        // Seleccionar el primer negocio por defecto
        const businessId = businesses[0].id;

        // Cargar los productos del negocio seleccionado
        const productsResponse = await fetch(`${API_URL}/products/business/${businessId}`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        if (!productsResponse.ok) {
            throw new Error('No se pudieron cargar los productos.');
        }

        const products = await productsResponse.json();
        const container = document.getElementById('productsList');

        if (products.length === 0) {
            container.innerHTML = '<p>No tienes productos creados para este negocio.</p>';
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
                        <a href="/products/${product.id}" class="btn btn-primary">Ver Producto</a>
                    </div>
                </div>
            </div>
            `;
        });
        html += '</div>';
        container.innerHTML = html;

    } catch (error) {
        console.error('Error:', error);
        document.getElementById('productsList').innerHTML = `<div class="alert alert-danger">Error al cargar los productos: ${error.message}</div>`;
    }
});
</script>
@endsection
