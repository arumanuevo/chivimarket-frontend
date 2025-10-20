@extends('layouts.app')
@section('title', 'Iniciar Sesión')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Iniciar Sesión</div>
            <div class="card-body">
                <form id="loginForm">
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
const API_URL = 'https://chivimarket.arumasoft.com/api';

document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const response = await fetch(`${API_URL}/login`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ email, password })
        });

        const data = await response.json();
        console.log("Respuesta de la API:", data); // Depuración

        if (response.ok) {
            
            if (data.token) {
                localStorage.setItem('token', data.token);
                console.log("Token guardado en localStorage:", data.token); // Depuración
                window.location.href = '/dashboard'; // Redirige al dashboard
            } else {
                alert('La respuesta de la API no contiene un token.');
            }
        } else {
            alert(data.message || 'Error al iniciar sesión');
        }
    } catch (error) {
        console.error("Error de conexión:", error); // Depuración
        alert('Error de conexión: ' + error.message);
    }
});
</script>
@endsection

