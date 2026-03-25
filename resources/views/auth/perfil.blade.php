
@extends('layouts.app') {{-- Reemplaza con tu layout base si es diferente --}}

@section('content')
<div class="container overflow-hidden">
    <div class="row gx-5">
        
        {{-- Columna Izquierda: Foto y Datos Principales --}}
        <div class="col-md-4">
            <div class="p-4 border bg-light rounded shadow-sm text-center">
                <h3 class="mb-3">Tu Perfil</h3>
                
                {{-- Sección del Avatar --}}
                <div class="mb-4">
                    {{-- Obtenemos la imagen de la sesión, que viene de la API --}}
                    @php
    $user = session('user_data'); // Usamos la misma variable que en el controlador
    // Si la imagen existe, le pegamos la URL de la API
    $avatarUrl = isset($user['imagen']) 
        ? 'http://127.0.0.1:8888/storage/' . $user['imagen'] 
        : 'https://via.placeholder.com/150';
@endphp
                    <img src="{{ $avatarUrl }}" alt="Avatar" class="rounded-circle img-thumbnail shadow" style="width: 150px; height: 150px; object-fit: cover;">
                    
                    {{-- Formulario separado para actualizar SOLO la foto --}}
                    <form action="{{ route('perfil.update.avatar') }}" method="POST" enctype="multipart/form-data" class="mt-3">
                        @csrf
                        <div class="input-group input-group-sm mb-2">
                            <input type="file" name="avatar" class="form-control" id="avatarInput" required>
                        </div>
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Actualizar Foto</button>
                    </form>
                </div>

                <hr>
                <p class="text-muted">Miembro desde: {{ \Carbon\Carbon::parse($user['created_at'])->format('d/m/Y') }}</p>
            </div>
        </div>

        {{-- Columna Derecha: Formularios de Edición Separados --}}
        <div class="col-md-8">
            <div class="bg-white p-4 rounded shadow-sm border">
                
                {{-- Manejo de Mensajes de Éxito y Error (Globales) --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- FORMULARIO 1: Datos Personales (Nombre) --}}
                <h4 class="mb-3 text-primary"><i class="bi bi-person-lines-fill"></i> Datos Personales</h4>
                <form action="{{ route('perfil.update.datos') }}" method="POST" class="mb-5 p-3 border rounded bg-light">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nombre Completo</label>
                        {{-- Usamos Auth::user()->name para el valor actual local --}}
                        <input type="text" name="name" class="form-control" id="name" value="{{ $user['nombres'] ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Correo Electrónico (No editable)</label>
                        <input type="email" class="form-control" value="{{ $user['correo'] ?? '' }}" readonly disabled>
                        <div class="form-text text-muted">El correo es tu identificador y no se puede cambiar.</div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Cambios Personales</button>
                </form>

                <hr class="my-4">

                {{-- FORMULARIO 2: Seguridad (Contraseña) --}}
                <h4 class="mb-3 text-danger"><i class="bi bi-shield-lock-fill"></i> Seguridad</h4>
                <form action="{{ route('perfil.update.password') }}" method="POST" class="p-3 border rounded bg-light">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-bold">Nueva Contraseña</label>
                            <input type="password" name="password" class="form-control" id="password" required placeholder="Mínimo 6 caracteres">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label fw-bold">Confirmar Nueva Contraseña</label>
                            <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-key-fill"></i> Actualizar Contraseña</button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection