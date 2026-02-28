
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

<form method="post" action ="{{route('regionales.store')}}" enctype="multipart/form-data">
    @csrf {{-- Token de seguridad obligatorio en Laravel --}}
    <input type="hidden" name="codigo" value=''{{csrf_token()}}">

    <label for="codigo">Codigo:</label>
    <input type="text" name="codigo" id="codigo" required>

    <label for="Denominacion">Denominacion:</label>
    <input type="text" name="Denominacion" id="Denominacion" required>

    <label for="Observaciones">Observaciones:</label>
    <input type="text" name="Observaciones" id="Observaciones" required>

    <td>
        <div class="form-group">
            <label for="cli_anexo_camara">Camara de Comercio</label>
            <div class="input-group">
                <input type="file" name="cli_anexo_camara" id="cli_anexo_camara">
            </div>
        </div>
    </td>
    <button type="submit">Enviar</button>

</form>


    <a href="{{route('regionales.index')}}">VOLVER</a>
@endsection





