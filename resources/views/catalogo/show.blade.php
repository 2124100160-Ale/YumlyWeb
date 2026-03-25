@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="row">
            @for($i = 0; $i < 3; $i++)
                <div class="{{ $i == 0 ? 'col-12 mb-3' : 'col-6' }}">
                    @if(isset($producto['imagenes'][$i]))
                        <img src="http://127.0.0.1:8888/storage/{{ $producto['imagenes'][$i]['ruta'] }}" 
                             class="img-fluid rounded shadow-sm w-100" 
                             style="object-fit: cover; height: {{ $i == 0 ? '400px' : '200px' }};">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center border" style="height: 200px;">
                            <span class="text-muted">Imagen {{ $i + 1 }} no disponible</span>
                        </div>
                    @endif
                </div>
            @endfor
        </div>
    </div>
    
    <div class="col-md-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('catalogo.index') }}">Catálogo</a></li>
                <li class="breadcrumb-item active">{{ $producto['nombre'] }}</li>
            </ol>
        </nav>
        
        <h1 class="display-5">{{ $producto['nombre'] }}</h1>
        <hr>
        <h3 class="text-success">$ {{ number_format($producto['precio'], 2) }}</h3>
        <p class="mt-4"><strong>Descripción:</strong><br>
        {{ $producto['descripcion'] ?? 'Sin descripción disponible.' }}</p>
        
        <div class="alert alert-info mt-4">
            <strong>Existencia:</strong> {{ $producto['existencia'] ?? 'Consultar' }} unidades
        </div>
        <form action="{{ route('carrito.add') }}" method="POST" class="mt-4">
    @csrf <input type="hidden" name="producto_id" value="{{ $producto['id'] }}">
    
    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-cart-plus"></i> Agregar al carrito 
        </button>
    </div>
</form>
        <a href="{{ route('catalogo.index') }}" class="btn btn-outline-dark mt-3">Volver al catálogo</a>
    </div>
</div>
@endsection