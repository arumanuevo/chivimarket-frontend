@extends('layouts.app')
@section('title', 'Detalle del Producto')
@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Detalle del Producto</div>
            <div class="card-body" id="productDetail">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Acciones</div>
            <div class="card-body">
                <a href="#" id="editProductButton" class="btn btn-warning">Editar</a>
                <button id="deleteProductButton" class="btn btn-danger">Eliminar</button>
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
    if (!token) {
        window.location.href = '/login';
        return;
    }

    // Obtener el ID del producto desde la URL
    const pathParts = window.location.pathname.split('/');
    const productId = pathParts[pathParts.length - 1];

    try {
        // Cargar los detalles del producto
        const response = await fetch(`${API_URL}/products/${productId}`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        if (!response.ok) {
            throw new Error('No se pudo cargar el producto.');
        }

        const product = await response.json();
        const container = document.getElementById('productDetail');

        // Mostrar los detalles del producto
        container.innerHTML = `
            <h3>${product.name}</h3>
            <p>${product.description || 'Sin descripción'}</p>
            <p><strong>Precio:</strong> $${product.price}</p>
            <p><strong>Stock:</strong> ${product.stock}</p>
            <p><strong>Categoría:</strong> ${product.category ? product.category.name : 'Sin categoría'}</p>
            <p><strong>Negocio:</strong> ${product.business ? product.business.name : 'Sin negocio'}</p>
        `;

    } catch (error) {
        console.error('Error:', error);
        document.getElementById('productDetail').innerHTML = `
            <div class="alert alert-danger">
                Error al cargar el producto: ${error.message}
            </div>
        `;
    }
});

// Eliminar producto
document.getElementById('deleteProductButton')?.addEventListener('click', async function() {
    if (!confirm('¿Estás seguro de eliminar este producto?')) return;

    const token = localStorage.getItem('token');
    const pathParts = window.location.pathname.split('/');
    const productId = pathParts[pathParts.length - 1];

    try {
        const response = await fetch(`${API_URL}/products/${productId}`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        if (response.ok) {
            window.location.href = '/products';
        } else {
            const errorData = await response.json();
            alert(errorData.message || 'Error al eliminar el producto');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error de conexión: ' + error.message);
    }
});
</script>
@endsection
