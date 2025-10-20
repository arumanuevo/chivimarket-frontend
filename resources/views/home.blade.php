@extends('layouts.app')
@section('title', 'Inicio')
@section('content')
<div class="row">
    <div class="col-md-12 text-center">
        <h1>¡Bienvenido a ChiviMarket!</h1>
        <p class="lead">El marketplace de Chivilcoy donde puedes encontrar y publicar negocios y productos locales.</p>
        @guest
        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn btn-primary me-2">Iniciar Sesión</a>
            <a href="{{ route('register') }}" class="btn btn-success">Registrarse</a>
        </div>
        @else
        <div class="mt-4">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir a mi Dashboard</a>
        </div>
        @endguest
    </div>
</div>
@endsection
