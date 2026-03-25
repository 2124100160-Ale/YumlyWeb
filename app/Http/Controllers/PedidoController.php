<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PedidoController extends Controller
{
    public function index() {
    $token = session('user_token');
    $user = session('user_data');

    // Llamada a la API para obtener pedidos del cliente
    $response = Http::withToken((string)$token)
        ->get("http://127.0.0.1:8888/api/pedidos"); // Ajusta la URL según tu api.php

    // Importante: Acceder a ['data'] porque tu API envuelve la respuesta ahí
    $pedidos = $response->json()['data'] ?? []; 

    return view('pedidos.index', compact('pedidos'));
}

    public function finalizar() {
    $carrito = session('carrito', []);
    $token = session('user_token');

    if (empty($carrito)) {
        return redirect()->route('carrito.index')->with('error', 'El carrito está vacío.');
    }

    $errores = 0;

    // RECORREMOS EL CARRITO
    foreach ($carrito as $item) {
        // Enviamos cada producto individualmente como pide tu API
        $response = Http::withToken((string)$token)
            ->post('http://127.0.0.1:8888/api/pedidos', [
                'producto_nombre' => $item['nombre'],
                'cantidad'        => $item['cantidad'],
                'total'           => $item['precio'] * $item['cantidad']
            ]);

        if (!$response->successful()) {
            $errores++;
        }
    }

    if ($errores == 0) {
        session()->forget('carrito'); // Vaciamos el carrito solo si todo salió bien
        return redirect()->route('pedidos.index')->with('success', '¡Pedido(s) realizado(s) con éxito!');
    }

    return redirect()->route('carrito.index')->with('error', 'Hubo problemas con ' . $errores . ' productos.');
}

    public function show($id) {
        $token = session('user_token');
        $response = Http::withToken((string)$token)
            ->get("http://127.0.0.1:8888/api/pedidos/detalle/{$id}");

        if ($response->successful()) {
            $pedido = $response->json()['data'];
            return view('pedidos.show', compact('pedido'));
        }
        return redirect()->route('pedidos.index');
    }

    // En la API: PedidoController.php -> método store
public function store(Request $request) {
    // ... validación ...
    
    $producto = Producto::where('nombre', $request->producto_nombre)->first();
    if ($producto && $producto->existencia >= $request->cantidad) {
        $producto->decrement('existencia', $request->cantidad); // ESTO resta el stock
        // ... crear pedido ...
    }
}


public function cancelar($id) {
    $token = session('user_token');

    // Llamamos a la API usando el método DELETE
    $response = Http::withToken((string)$token)
        ->delete("http://127.0.0.1:8888/api/pedidos/{$id}");

    if ($response->successful()) {
        return redirect()->route('pedidos.index')->with('success', 'Pedido cancelado correctamente y stock actualizado.');
    }

    return back()->with('error', 'No se pudo cancelar el pedido. Inténtalo de nuevo.');
}

}