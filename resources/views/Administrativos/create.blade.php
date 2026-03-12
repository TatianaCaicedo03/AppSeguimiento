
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

    <form method="post" action ="{{route('Administrativos.store')}}">
        @csrf {{-- Token de seguridad obligatorio en Laravel --}}
        <input type="hidden" name="NIS" value=''{{csrf_token()}}">

        <label for="NIS">Codigo:</label>
        <input type="text" name="NIS" id="NIS" required>

        <label for="Descripcion">Denominacion:</label>
        <input type="text" name="Descripcion" id="Descripcion" required>

        <button type="submit">Enviar</button>

    </form>


    <a href="{{route('Administrativos.index')}}">VOLVER</a>
@endsection
