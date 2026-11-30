{{-- resources/views/pedido/ok.blade.php --}}

@extends('layouts.app')

@section('titulo', 'Pedido')

@section('contenido')
<h2>Ok</h2>
<p>Tu pedido con código {{ $pedido['codigo'] }} de {{ $pedido['unidades'] }} unidades se ha realizado correctamente.</p>
@endsection
