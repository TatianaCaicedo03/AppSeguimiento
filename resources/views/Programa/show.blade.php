@extends('layouts.app')

@section('content')

    <h1>DETALLES DE PROGRAMA </h1>
    <div class="form-container">
        <thead>
        <tr>
            <p><strong>NIS:</strong> {{ $programadeformacion->NIS }}</p>
            <p><strong>Denominacion:</strong> {{ $programadeformacion->Denominacion }}</p>
            <p><strong>Observaciones:</strong> {{ $programadeformacion->Observaciones }}</p>
        </tr>
        </thead>

        <a href="{{ route('Programa.index') }}">Volver</a>

    </div>

@endsection

