<?php

namespace App\Http\Controllers;

use App\Classes\Carta;
use Illuminate\Http\Request;

class PedidoController extends Controller {
    function index() {
        return view('pedido.index');
    }

    function create(Request $request) {
        $datos = $request->validate([
            'codigo' => ['required', 'in:A,B,C,D'],
            'unidades' => ['required', 'integer', 'min:1']
        ]); //dd($datos);

        session(['pedido' => $datos]);

        return redirect()->route('pedido.ok');
    }

    function ok() {
        $codigo = session('pedido')['codigo'];
        $unidades = session('pedido')['unidades'];
        $producto = Carta::carta()[$codigo];
        $precio = $producto['precio'];
        $total = $unidades * $precio;
        return view('pedido.ok', ['pedido' => session('pedido'), 'total' => $total]);
    }
}
