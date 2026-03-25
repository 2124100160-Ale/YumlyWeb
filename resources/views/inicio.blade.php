@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-light rounded-3">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Bienvenido a Yumly </h1>
        <p class="col-md-8 fs-4">Su cocina digital donde encontrará los mejores platillos</p>
        <a href="{{ route('catalogo.index') }}" class="btn btn-primary btn-lg">Ver Menú</a>
    </div>
</div>
@endsection