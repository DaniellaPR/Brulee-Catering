@extends('layouts.app')

@section('title', 'Brúlée — Contáctanos')

@section('cabecera-text')
    <h1 class="Texto-cabecera m-3">Contáctanos</h1>
@endsection


@section('content')
    <h1>Contáctanos</h1>

    @if(session('contacto_ok'))
        <div class="alert alert-success">{{ session('contacto_ok') }}</div>
    @endif

    <form method="POST" action="{{ route('contacto.enviar') }}">
        @csrf

        <div>
            <label>Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}">
            @error('nombre') <small>{{ $message }}</small> @enderror
        </div>

        <div>
            <label>Correo</label>
            <input type="email" name="correo" value="{{ old('correo') }}">
            @error('correo') <small>{{ $message }}</small> @enderror
        </div>

        <div>
            <label>Mensaje</label>
            <textarea name="mensaje" rows="5">{{ old('mensaje') }}</textarea>
            @error('mensaje') <small>{{ $message }}</small> @enderror
        </div>

        <button type="submit">Enviar</button>
    </form>
@endsection