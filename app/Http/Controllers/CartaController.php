<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    public function create() {
        return view('carta.create');
    }

    public function store(Request $request) {
        $datos = $request->validate([
            'codigo' => ['required', 'unique:productos,codigo'],
            'nombre' => ['required', 'min:1'],
            'precio' => ['required', 'numeric', 'min:0.01']
        ]);

        Producto::create($datos);

        return to_route('carta.index');
    }

    public function edit(Producto $producto) {
        return view('carta.edit', ['producto' => $producto]);
    }

    public function update(Request $request, Producto $producto) {
        $datos = $request->validate([
            'codigo' => ['required', Rule::unique('productos', 'codigo')->ignore($producto->id)],
            'nombre' => ['required', 'min:1'],
            'precio' => ['required', 'numeric', 'min:0.01']
        ]);

        $producto->update($datos);

        return to_route('carta.index');
    }

    public function deleteForm(Producto $producto) {
        return view('carta.delete', ['producto' => $producto]);
    }

    public function delete(Producto $producto) {
        $producto->delete();

        return to_route('carta.index');
    }
}
