<?php

namespace App\Http\Controllers;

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
        return view('pedido.ok', ['pedido' => session('pedido')]);
    }
}
