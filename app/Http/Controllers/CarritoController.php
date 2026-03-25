<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CarritoController extends Controller
{
    // 1. Ver el carrito
    public function index()
    {
        // Obtenemos el carrito de la sesión (si no hay nada, mandamos un array vacío)
        $carrito = session()->get('carrito', []);
        return view('carrito.index', compact('carrito'));
    }

    // 2. Agregar producto al carrito
    public function add(Request $request)
    {
        $id = $request->input('producto_id');

        // Consultamos a la API (Puerto 8888) para traer los datos del producto
        $response = Http::get("http://127.0.0.1:8888/api/productos/{$id}");
        $producto = $response->json();

        // Obtenemos el carrito actual de la sesión
        $carrito = session()->get('carrito', []);

        // Si el producto YA existe en el carrito, aumentamos la cantidad
        if (array_key_exists($id, $carrito)) {
            $carrito[$id]['cantidad']++;
        } else {
            // Si es NUEVO, lo agregamos con los datos de la API
            // Usamos la primera imagen de la relación 'imagenes' si existe
            $imagenRuta = !empty($producto['imagenes']) ? $producto['imagenes'][0]['ruta'] : 'default.jpg';

            $carrito[$id] = [
                "id" => $producto['id'],
                "nombre" => $producto['nombre'],
                "precio" => $producto['precio'],
                "cantidad" => 1,
                "imagen" => $imagenRuta
            ];
        }

        // Guardamos el arreglo actualizado en la sesión
        session()->put('carrito', $carrito);

        return redirect()->route('carrito.index')->with('success', 'Producto agregado al carrito');
    }


    // 3. Eliminar un producto
    public function remove(Request $request)
    {
        if($request->id) {
            $carrito = session()->get('carrito');
            if(isset($carrito[$request->id])) {
                unset($carrito[$request->id]); // Borramos el ID del arreglo
                session()->put('carrito', $carrito);
            }
            return redirect()->back()->with('success', 'Producto eliminado');
        }
    }

    // 4. Vaciar carrito
    public function clear()
    {
        session()->forget('carrito'); // Borra la clave 'carrito' de la sesión
        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado');
    }

   public function update(Request $request)
{
    if($request->id && $request->cantidad) {
        $carrito = session()->get('carrito');
        $carrito[$request->id]["cantidad"] = $request->cantidad;
        session()->put('carrito', $carrito);
        return redirect()->back()->with('success', 'Cantidad actualizada');
    }
}

public function finalizarPedido() {
    $token = session('user_token');
    $user = session('user_data');
    $carrito = session('carrito', []);

    if (empty($carrito)) return back()->with('error', 'El carrito está vacío');

    // Estructura que suele pedir una API de pedidos
    $response = Http::withToken((string)$token)->post('http://127.0.0.1:8888/api/pedidos/crear', [
        'cliente_id' => $user['id'],
        'items' => $carrito, // Enviamos el arreglo del carrito
        'total' => collect($carrito)->sum(fn($i) => $i['precio'] * $i['cantidad'])
    ]);

    if ($response->successful()) {
        session()->forget('carrito'); // ¡REGLA DE ORO: Vaciar carrito!
        return redirect()->route('pedidos.index')->with('success', 'Pedido creado con éxito');
    }

    return back()->with('error', 'Error al procesar el pedido en la API');
}

}
