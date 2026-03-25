@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tu Carrito de Compras</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(count($carrito) > 0)
        <div class="table-responsive shadow-sm">
            <table class="table align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Imagen</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($carrito as $id => $item)
                        @php 
                            $subtotal = $item['precio'] * $item['cantidad']; 
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                <img src="http://127.0.0.1:8888/storage/{{ $item['imagen'] }}" width="80" class="rounded">
                            </td>
                            <td>{{ $item['nombre'] }}</td>
                            <td>${{ number_format($item['precio'], 2) }}</td>
                            <td>
                                <form action="{{ route('carrito.update') }}" method="POST" class="d-flex">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" 
                                           min="1" class="form-control form-control-sm me-2" style="width: 70px;">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">🔄</button>
                                </form>
                            </td>
                            <td>${{ number_format($subtotal, 2) }}</td>
                            <td>
                                <form action="{{ route('carrito.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <button class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div> {{-- Fin de table-responsive --}}

        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="{{ route('carrito.clear') }}" class="btn btn-outline-danger">Vaciar Carrito</a>
            
            <div class="text-end">
                <h4>Total a pagar: <span class="text-success">${{ number_format($total, 2) }}</span></h4>
                {{-- BOTÓN DE CONFIRMAR --}}
                <a href="{{ route('pedidos.finalizar') }}" class="btn btn-success btn-lg px-5 shadow">
                    Confirmar y Pagar Pedido
                </a>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <h4>Tu carrito está vacío</h4>
            <a href="/catalogo" class="btn btn-primary mt-3">Ir al catálogo</a>
        </div>
    @endif
</div>
@endsection