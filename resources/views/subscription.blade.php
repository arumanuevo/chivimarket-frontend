@extends('layouts.app')
@section('title', 'Mi Suscripción')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Mi Suscripción</div>
            <div class="card-body">
                <div id="subscriptionInfo">
                    <!-- Información de la suscripción actual -->
                </div>
                <hr>
                <h4>Actualizar Suscripción</h4>
                <form id="upgradeSubscriptionForm">
                    <div class="mb-3">
                        <label for="plan" class="form-label">Seleccionar Plan</label>
                        <select class="form-select" id="plan" required>
                            <option value="">Selecciona un plan</option>
                            <option value="free">Free (1 negocio, 10 productos)</option>
                            <option value="basic">Basic (3 negocios, 50 productos)</option>
                            <option value="premium">Premium (10 negocios, 1000 productos)</option>
                            <option value="enterprise">Enterprise (50 negocios, 5000 productos)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Método de Pago</label>
                        <select class="form-select" id="payment_method" required>
                            <option value="">Selecciona un método de pago</option>
                            <option value="mercadopago">MercadoPago</option>
                            <option value="transferencia">Transferencia Bancaria</option>
                            <option value="tarjeta">Tarjeta de Crédito</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar Suscripción</button>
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
        // Cargar información de la suscripción actual
        const response = await fetch(`${API_URL}/subscription`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
            }
        });
        if (!response.ok) {
            throw new Error('No se pudo cargar la información de la suscripción.');
        }
        const subscription = await response.json();
        const container = document.getElementById('subscriptionInfo');
        container.innerHTML = `
            <h4>Plan Actual: ${subscription.type ? subscription.type.charAt(0).toUpperCase() + subscription.type.slice(1) : 'Free'}</h4>
            <p><strong>Límite de Negocios:</strong> ${getMaxBusinessesForSubscription(subscription.type)}</p>
            <p><strong>Límite de Productos:</strong> ${getProductLimitForPlan(subscription.type)}</p>
            <p><strong>Estado:</strong> ${subscription.is_active ? 'Activa' : 'Inactiva'}</p>
            <p><strong>Vencimiento:</strong> ${subscription.ends_at ? new Date(subscription.ends_at).toLocaleDateString() : 'N/A'}</p>
        `;
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('subscriptionInfo').innerHTML = `
            <div class="alert alert-danger">
                Error al cargar la información de la suscripción: ${error.message}
            </div>
        `;
    }
});
// Función para obtener el límite de negocios según el plan
function getMaxBusinessesForSubscription(plan) {
    const limits = {
        'free': 1,
        'basic': 3,
        'premium': 10,
        'enterprise': 50
    };
    return limits[plan] || 1;
}
// Función para obtener el límite de productos según el plan
function getProductLimitForPlan(plan) {
    const limits = {
        'free': 10,
        'basic': 50,
        'premium': 1000,
        'enterprise': 5000
    };
    return limits[plan] || 10;
}
// Manejar el envío del formulario de actualización
// Manejar el envío del formulario de actualización
document.getElementById('upgradeSubscriptionForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const token = localStorage.getItem('token');
    const plan = document.getElementById('plan').value;
    const paymentMethod = document.getElementById('payment_method').value;

    // Validar que se haya seleccionado un método de pago si el plan no es 'free'
    if (plan !== 'free' && !paymentMethod) {
        alert('Debes seleccionar un método de pago para actualizar a este plan.');
        return;
    }

    try {
        const response = await fetch(`${API_URL}/subscription/upgrade`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ plan, payment_method: paymentMethod })
        });
        const data = await response.json();
        if (response.ok) {
            alert(data.message);
            window.location.reload(); // Recargar la página para ver los cambios
        } else {
            alert(data.message || 'Error al actualizar la suscripción');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error de conexión: ' + error.message);
    }
});

</script>
@endsection
