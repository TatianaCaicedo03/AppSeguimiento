@extends('layouts.app')

@section('content')
    <form method="post" action ="{{route('Programa.create')}}">
        @csrf {{-- Token de seguridad obligatorio en Laravel --}}
        <input type="hidden" name="NIS" value=''{{csrf_token()}}">

        <label for="NIS">NIS:</label>
        <input type="text" name="NIS" id="NIS" required>

        <label for="Denominacion">Denominacion:</label>
        <input type="text" name="Denominacion" id="Denominacion" required>

        <label for="Observaciones">Observaciones:</label>
        <input type="text" name="Observaciones" id="Observaciones" required>

        <button type="submit">Enviar</button>

    </form>


    <a href="{{route('regionales.index')}}">VOLVER</a>


@endsection


