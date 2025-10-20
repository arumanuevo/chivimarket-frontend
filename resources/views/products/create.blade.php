@extends('layouts.app')
@section('title', 'Crear Producto')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Crear Nuevo Producto</div>
            <div class="card-body">
                <form id="createProductForm">
                    <div class="mb-3">
                        <label for="business_id" class="form-label">Negocio</label>
                        <select class="form-select" id="business_id" required>
                            <!-- Se cargarán dinámicamente los negocios del usuario -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre del Producto</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control" id="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="price" required>
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="number" class="form-control" id="stock" required>
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categoría</label>
                        <select class="form-select" id="category_id" required>
                            <!-- Se cargarán dinámicamente las categorías -->
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Crear Producto</button>
                </form>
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
        // Cargar negocios del usuario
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
        const businessSelect = document.getElementById('business_id');

        if (businesses.length === 0) {
            businessSelect.innerHTML = '<option value="">No tienes negocios creados</option>';
            return;
        }

        // Cargar negocios en el select
        businesses.forEach(business => {
            const option = document.createElement('option');
            option.value = business.id;
            option.textContent = business.name;
            businessSelect.appendChild(option);
        });

        // Cargar categorías de productos
        const categoriesResponse = await fetch(`${API_URL}/product-categories`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        if (!categoriesResponse.ok) {
            throw new Error('No se pudieron cargar las categorías.');
        }

        const categories = await categoriesResponse.json();
        const categorySelect = document.getElementById('category_id');

        // Cargar categorías en el select
        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name;
            categorySelect.appendChild(option);
        });

    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar los datos: ' + error.message);
    }
});

// Manejar el envío del formulario
document.getElementById('createProductForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const token = localStorage.getItem('token');
    const businessId = document.getElementById('business_id').value;
    const name = document.getElementById('name').value;
    const description = document.getElementById('description').value;
    const price = document.getElementById('price').value;
    const stock = document.getElementById('stock').value;
    const categoryId = document.getElementById('category_id').value;

    try {
        const response = await fetch(`${API_URL}/businesses/${businessId}/products`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                name: name,
                description: description,
                price: price,
                stock: stock,
                category_id: categoryId
            })
        });

        const data = await response.json();
        if (response.ok) {
            window.location.href = '/products';
        } else {
            alert(data.message || 'Error al crear el producto: ' + (data.message || 'Sin detalles del error'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error de conexión: ' + error.message);
    }
});
</script>
@endsection
