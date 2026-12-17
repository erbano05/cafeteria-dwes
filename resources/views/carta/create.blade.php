{{-- resources/views/carta/create.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Carta')

@section('contenido')
<h2>Crear Producto</h2>
<form method="POST" action="{{ route('carta.store') }}">
    @csrf
    Código: <input type="text" name="codigo" value="{{ old('codigo') }}"><br>
    Nombre: <input type="text" name="nombre" value="{{ old('nombre') }}"><br>
    Precio: <input type="number" step="0.01" name="precio" value="{{ old('precio') }}"><br>
    <button>Guardar</button>
</form>
@endsection
