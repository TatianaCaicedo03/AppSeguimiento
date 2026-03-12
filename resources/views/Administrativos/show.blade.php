@extends('layouts.app')

@section('content')

    <h1>DETALLES DE ROL </h1>
    <div class="form-container">
        <thead>
        <tr>
            <p><strong>NIS:</strong> {{ $rol->NIS }}</p>
            <p><strong>Descripcion:</strong> {{ $rol->Descripcion }}</p>

        </tr>
        </thead>

        <a href="{{ route('Administrativos.index') }}">Volver</a>

    </div>

@endsection
