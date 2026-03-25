@extends('layouts.app')

@section('content')
<h1>Contacto</h1>
<p>¿Tienes alguna duda sobre nuestras pizzas? ¡Escríbenos!</p>
<form>
    <div class="mb-3">
        <label class="form-label">Tu Correo</label>
        <input type="email" class="form-control" placeholder="nombre@ejemplo.com">
    </div>
    <div class="mb-3">
        <label class="form-label">Mensaje</label>
        <textarea class="form-control" rows="3"></textarea>
    </div>
    <button type="button" class="btn btn-dark">Enviar Mensaje</button>
</form>
@endsection