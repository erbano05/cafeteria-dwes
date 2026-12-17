{{-- resources/views/carta/edit.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Carta')

@section('contenido')
<h2>Editar Producto</h2>
<form method="POST" action="{{ route('carta.update', ['producto' => $producto]) }}">
    @csrf
    @method("PUT")

    Código: <input type="text" name="codigo" value="{{ old('codigo', $producto->codigo) }}"><br>
    @error('codigo')
        <p>{{ $message }}</p>
    @enderror

    Nombre: <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}"><br>
    @error('nombre')
        <p>{{ $message }}</p>
    @enderror

    Precio: <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}"><br>
    @error('precio')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Guardar</button>
    <button type="button" onclick="window.location.href='{{ route('carta.index') }}'">
        Cancelar
    </button>
    <button type="button" onclick="window.location.href='{{ route('carta.delete_form', ['producto' => $producto]) }}'">Borrar</button>
</form>
@endsection
