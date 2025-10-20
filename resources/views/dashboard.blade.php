@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 id="welcomeMessage">Bienvenido</h2>
        <div class="card mt-4">
            <div class="card-header">Mis Negocios</div>
            <div class="card-body">
                <a href="{{ route('businesses.create') }}" class="btn btn-primary mb-3">Crear Nuevo Negocio</a>
                <div id="businessesList"></div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
const API_URL = 'https://chivimarket.arumasoft.com/api';
console.log('sosososos');
document.addEventListener('DOMContentLoaded', async function() {
    const token = localStorage.getItem('token');
    if (!token) {
        window.location.href = '/login';
        return;
    }

    // Cargar datos del usuario
    try {
        const userResponse = await fetch(`${API_URL}/user`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        if (userResponse.ok) {
            const userData = await userResponse.json();
            document.getElementById('welcomeMessage').textContent = `Bienvenido, ${userData.name}`;
        } else {
            localStorage.removeItem('token');
            window.location.href = '/login';
        }
    } catch (error) {
        console.error("Error al cargar datos del usuario:", error);
        localStorage.removeItem('token');
        window.location.href = '/login';
    }

    // Cargar negocios
    await loadBusinesses();
});

async function loadBusinesses() {
    const token = localStorage.getItem('token');
    try {
        const response = await fetch(`${API_URL}/businesses`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });

        if (response.status === 401) {
            localStorage.removeItem('token');
            window.location.href = '/login';
            return;
        }

        const businesses = await response.json();
        const container = document.getElementById('businessesList');
        if (businesses.length === 0) {
            container.innerHTML = '<p>No tienes negocios creados.</p>';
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
                        <a href="/businesses/${business.id}" class="btn btn-primary">Ver Negocio</a>
                    </div>
                </div>
            </div>
            `;
        });
        html += '</div>';
        container.innerHTML = html;
    } catch (error) {
        console.error('Error al cargar negocios:', error);
    }
}
</script>
@endsection


