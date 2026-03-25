<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CatalogoController extends Controller
{
    public function index() {
    try {
        $response = Http::get('http://127.0.0.1:8888/api/productos');
        
        // Si la respuesta es exitosa, pasamos los datos, si no, un arreglo vacío
        $productos = $response->successful() ? $response->json() : [];
    } catch (\Exception $e) {
        $productos = []; // En caso de que la API esté apagada
    }

    return view('catalogo.index', compact('productos'));
}

    public function show($id) {
        $response = Http::get('http://127.0.0.1:8888/api/productos/' . $id);
        $producto = $response->json();

        return view('catalogo.show', compact('producto'));
    }
}

