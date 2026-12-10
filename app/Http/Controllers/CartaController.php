<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CartaController extends Controller {
    public function index() {
        return view("carta.index", [
            "productos" => Producto::orderBy('codigo')->get(),
        ]);
    }

    public function view($codigo) {
        $producto = Producto::where('codigo', $codigo)->first();

        if ($producto === null) {
            abort(404, 'Producto no hallado');
        }

        return view('carta.view', ['producto' => $producto]);
    }
}
