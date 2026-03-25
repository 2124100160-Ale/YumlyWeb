@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Detalle del Pedido #{{ $pedido['id'] }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Producto:</strong> {{ $pedido['producto_nombre'] }}</p>
            <p><strong>Cantidad:</strong> {{ $pedido['cantidad'] }} unidades</p>
            <p><strong>Total Pagado:</strong> ${{ number_format($pedido['total'], 2) }}</p>
            <p><strong>Estado:</strong> <span class="badge bg-info">{{ $pedido['estado'] }}</span></p>
            <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($pedido['created_at'])->format('d/m/Y H:i') }}</p>
            <hr>
            <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Volver a la lista</a>
        </div>
    </div>
</div>
@endsection