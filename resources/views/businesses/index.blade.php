@extends('layouts.app')
@section('title', 'Mis Negocios')
@section('content')
<div class="row">
    <div class="col-md-12">
        <h2>Mis Negocios</h2>
        <div class="card mt-4">
            <div class="card-header">Listado de Negocios</div>
            <div class="card-body">
                <a href="{{ route('businesses.create') }}" class="btn btn-primary mb-3" id="createBusinessButton">Crear Nuevo Negocio</a>
                <div id="businessesList">
                    <!-- Aquí se cargarán los negocios -->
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
    const token = localStorage.getItem('token');
    if (!token) {
        window.location.href = '/login';
        return;
    }

    // Verificar si el usuario puede crear más negocios
    try {
        const subscriptionCheckResponse = await fetch(`${API_URL}/subscription/check-business`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        const subscriptionCheck = await subscriptionCheckResponse.json();
        const createBusinessButton = document.getElementById('createBusinessButton');

        if (!subscriptionCheck.can_create) {
            createBusinessButton.classList.add('disabled');
            createBusinessButton.setAttribute('title', subscriptionCheck.message);
            createBusinessButton.addEventListener('click', function(e) {
                e.preventDefault();
                alert(subscriptionCheck.message);
            });
        }
    } catch (error) {
        console.error('Error al verificar suscripción:', error);
    }

    // Cargar negocios del usuario
    await loadBusinesses();
});

async function loadBusinesses() {
    const token = localStorage.getItem('token');
    const response = await fetch(`${API_URL}/businesses`, {
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
        }
    });

    const businesses = await response.json();
    const container = document.getElementById('businessesList');

    if (businesses.length === 0) {
        container.innerHTML = '<p>No tienes negocios creados.</p>';
        return;
    }

    let html = '<div class="row">';
    businesses.forEach(business => {
        const statusClass = business.is_active ? 'text-success' : 'text-danger';
        const statusText = business.is_active ? 'Activo' : 'Inactivo (Plan degradado)';
        const disabledAttr = business.is_active ? '' : 'disabled';

        html += `
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">${business.name} <span class="${statusClass}">${statusText}</span></h5>
                    <p class="card-text">${business.description || 'Sin descripción'}</p>
                    <a href="/businesses/${business.id}" class="btn btn-primary ${disabledAttr}">Ver Negocio</a>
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


