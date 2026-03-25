
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PedidoController;


/*
|--------------------------------------------------------------------------
| Rutas Públicas (Inicio, Nosotros, Contacto)
|--------------------------------------------------------------------------
*/
Route::view('/', 'inicio')->name('inicio');
Route::view('/nosotros', 'nosotros')->name('nosotros');
Route::view('/contacto', 'contacto')->name('contacto');

/*
|--------------------------------------------------------------------------
| Catálogo de Productos (Consumo de API)
|--------------------------------------------------------------------------
*/
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/catalogo/{id}', [CatalogoController::class, 'show'])->name('catalogo.show');

/*
|--------------------------------------------------------------------------
| Gestión del Carrito (Sesiones)
|--------------------------------------------------------------------------
*/
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito/agregar', [CarritoController::class, 'add'])->name('carrito.add');
Route::post('/carrito/actualizar', [CarritoController::class, 'update'])->name('carrito.update');
Route::post('/carrito/eliminar', [CarritoController::class, 'remove'])->name('carrito.remove');
Route::get('/carrito/vaciar', [CarritoController::class, 'clear'])->name('carrito.clear');

/*
|--------------------------------------------------------------------------
| Autenticación (Login, Registro, Logout)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::get('/registro', [AuthController::class, 'showRegistro'])->name('registro');
Route::post('/registro', [AuthController::class, 'register'])->name('registro.store');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Gestión de Perfil
|--------------------------------------------------------------------------
*/
// Rutas del Perfil
Route::get('/perfil', [AuthController::class, 'perfil'])->name('perfil');

// Estas son las rutas que tu formulario está llamando:
Route::post('/perfil/avatar', [AuthController::class, 'updateAvatar'])->name('perfil.update.avatar');
Route::post('/perfil/datos', [AuthController::class, 'updateGeneral'])->name('perfil.update.datos');
Route::post('/perfil/password', [AuthController::class, 'updatePassword'])->name('perfil.update.password');


/*|--------------------------------------------------------------------------
| Gestión de Pedidos
|--------------------------------------------------------------------------*/
// Rutas de Pedidos
Route::get('/mis-pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
Route::get('/pedido/detalle/{id}', [PedidoController::class, 'show'])->name('pedidos.show');
Route::get('/carrito/finalizar', [PedidoController::class, 'finalizar'])->name('pedidos.finalizar');
Route::delete('/pedidos/cancelar/{id}', [PedidoController::class, 'cancelar'])->name('pedidos.cancelar');