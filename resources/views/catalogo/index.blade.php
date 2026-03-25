@extends('layouts.app') {{-- Esto es lo que trae el menú negro y el footer --}}

@section('content')
<div class="container">
    <h1 class="text-center my-4">Nuestro Menú</h1>
    <hr>
    
    <div class="row">
        @foreach($productos as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    {{-- Imagen desde la API --}}
                    @if(!empty($item['imagenes']) && isset($item['imagenes'][0]))
                        <img src="http://127.0.0.1:8888/storage/{{ $item['imagenes'][0]['ruta'] }}" 
                             class="card-img-top" alt="{{ $item['nombre'] }}" 
                             style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=Sin+Imagen" class="card-img-top">
                    @endif
                    
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold">{{ $item['nombre'] }}</h5>
                        <p class="text-success fs-5 fw-bold">$ {{ number_format($item['precio'], 2) }}</p>
                        
                        <div class="d-grid">
                            <a href="{{ route('catalogo.show', $item['id']) }}" class="btn btn-dark">
                                Ver Detalle 🔍
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection