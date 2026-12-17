{{-- resources/views/carta/delete.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Carta')

@section('contenido')
<h2>Borrar Producto</h2>
<p>Estas seguro de que quieres borrar el producto:</p>
<ul>
    <li>Código: {{ $producto->codigo }}</li>
    <li>Nombre: {{ $producto->nombre }}</li>
    <li>Precio: {{ number_format($producto->precio, 2, ',', '.') }}€</li>
</ul>
<form method="POST" action="{{ route('carta.delete', ['producto' => $producto]) }}">
    @csrf
    @method('DELETE')

    <button type="submit">Borrar</button>
    <button type="button" onclick="window.location.href='{{ route('vista_producto', ['codigo' => $producto->codigo]) }}'">Cancelar</button>
</form>
@endsection
