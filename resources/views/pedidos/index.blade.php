@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-box-seam"></i> Mis Pedidos</h2>
        <a href="{{ url('/') }}" class="btn btn-outline-primary">
            <i class="bi bi-cart"></i> Continuar Comprando
        </a>
    </div>

    {{-- Alertas de Éxito o Error --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4"># Pedido</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pedidos as $pedido)
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $pedido['id'] }}</td>
                                <td>{{ $pedido['producto_nombre'] }}</td>
                                <td>{{ $pedido['cantidad'] }}</td>
                                <td class="text-success fw-bold">${{ number_format($pedido['total'], 2) }}</td>
                                <td>
                                    <span class="badge rounded-pill bg-{{ $pedido['estado'] == 'pendiente' ? 'warning text-dark' : 'success' }}">
                                        {{ ucfirst($pedido['estado']) }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($pedido['created_at'])->format('d/m/Y H:i') }}</td>
                                <td class="text-center">
                                    {{-- Botón Detalle (Abre Modal) --}}
                                    <button type="button" class="btn btn-sm btn-info text-white shadow-sm" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalPedido{{ $pedido['id'] }}">
                                        <i class="bi bi-eye"></i> Ver
                                    </button>

                                    {{-- Estructura del Modal --}}
                                    <div class="modal fade" id="modalPedido{{ $pedido['id'] }}" tabindex="-1" aria-labelledby="modalLabel{{ $pedido['id'] }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header bg-info text-white">
                                                    <h5 class="modal-title" id="modalLabel{{ $pedido['id'] }}">
                                                        <i class="bi bi-info-circle"></i> Detalle del Pedido #{{ $pedido['id'] }}
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-start p-4">
                                                    <div class="mb-3">
                                                        <label class="text-muted small fw-bold uppercase">PRODUCTO</label>
                                                        <p class="h5">{{ $pedido['producto_nombre'] }}</p>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-6 border-end">
                                                            <label class="text-muted small fw-bold">CANTIDAD</label>
                                                            <p class="mb-0">{{ $pedido['cantidad'] }} unidades</p>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="text-muted small fw-bold">TOTAL PAGADO</label>
                                                            <p class="mb-0 text-success fw-bold">${{ number_format($pedido['total'], 2) }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="text-muted small fw-bold">ESTADO ACTUAL</label>
                                                        <div>
                                                            <span class="badge bg-warning text-dark">{{ ucfirst($pedido['estado']) }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="pt-3 border-top mt-3">
                                                        <small class="text-muted">Realizado el: {{ \Carbon\Carbon::parse($pedido['created_at'])->format('d/m/Y \a \l\a\s H:i') }} hs</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                    
                                                    {{-- Formulario para Cancelar --}}
                                                    <form action="{{ route('pedidos.cancelar', $pedido['id']) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de cancelar este pedido? Se devolverá el stock.')">
                                                            <i class="bi bi-x-circle"></i> Cancelar Pedido
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-emoji-frown d-block mb-2" style="font-size: 2rem;"></i>
                                    Aún no has realizado ningún pedido.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection