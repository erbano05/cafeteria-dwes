{{-- resources/views/pedido/index.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Pedido')

@section('contenido')
<h2>Pedido</h2>
<form method="POST" action="{{ route('pedido.guardar') }}">
    @csrf
    <p>Código
        <input name="codigo" value="{{ old('codigo') }}">
        @error('codigo')
            <p>{{ $message }}</p>
        @enderror
    </p>
    <p>Unidades
        <input name="unidades" type="number" value="{{ old('unidades') }}">
        @error('unidades')
            <p>{{ $message }}</p>
        @enderror
    </p>
    <button>Pedir</button>
</form>
@endsection
