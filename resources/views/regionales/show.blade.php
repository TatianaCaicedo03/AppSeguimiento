@extends('layouts.app')

@section('content')

<h1>DETALLES DE REGIONAL </h1>
<div class="form-container">
    <thead>
    <tr>
    <p><strong>NIS:</strong> {{ $regionales->NIS }}</p>
<p><strong>Codigo:</strong> {{ $regionales->codigo }}</p>
<p><strong>Denominacion:</strong> {{ $regionales->Denominacion }}</p>
    <p><strong>Observaciones:</strong> {{ $regionales->Observaciones }}</p>
    </tr>
    </thead>

    <a href="{{ route('regionales.index') }}">Volver</a>

</div>

@endsection
