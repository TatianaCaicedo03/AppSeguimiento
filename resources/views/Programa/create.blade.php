@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <form method="post" action ="{{route('Programa.store')}}">
        @csrf {{-- Token de seguridad obligatorio en Laravel --}}
        <input type="hidden" name="NIS" value=''{{csrf_token()}}">

        <label for="NIS">NIS:</label>
        <input type="number" name="NIS" id="NISNIS" required>

        <label for="Denominacion">Denominacion:</label>
        <input type="text" name="Denominacion" id="Denominacion" required>

        <label for="Observaciones">Observaciones:</label>
        <input type="text" name="Observaciones" id="Observaciones" required>

        <button type="submit">Enviar</button>

    </form>


    <a href="{{route('Programa.index')}}">VOLVER</a>


@endsection


