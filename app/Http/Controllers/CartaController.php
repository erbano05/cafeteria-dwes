<?php

namespace App\Http\Controllers;

use App\Classes\Carta;
use Illuminate\Http\Request;

class CartaController extends Controller {
    public function index() {
        return view("carta.index", [
            "productos" => Carta::carta(),
        ]);
    }

    public function view($codigo) {
        $producto = [];

        foreach(Carta::carta() as $produ) {
            if ($produ["codigo"] === $codigo) {
                $producto = $produ;
                break;
            }
        } //return $producto;

        if(!empty($producto)) {
            return view('carta.view', [
                'producto' => $producto
            ]);
        }

        abort(404, 'Producto no hallado');
    }
}
