@extends('layouts.app')

@section('content')
    <form action="{{ route('Administrativos.destroy', $Administrativos->NIS) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" CLASS="btn-danger"
                onclick="return confirm('¿Seguro que deseas eliminar este registro de la BD?')">
            Eliminar
        </button>

@endsection
