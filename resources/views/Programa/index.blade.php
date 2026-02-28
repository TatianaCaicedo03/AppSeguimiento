
@extends('layouts.app')

@section('content')
    <h1>Lista de Programas de formacion</h1>
    <table border="1">
        <thead>
        <tr>
            <th>NIS</th>
            <th>Denominacion</th>
            <th>Observaciones</th>
        </tr>
        </thead>
        <tbody>
        @foreach($programadeformacion as $programadeformacion)
            <tr>
                <td>{{$programadeformacion ->NIS}}</td>
                <td>{{$programadeformacion->Denominacion }}</td>
                <td>{{$programadeformacion->Observaciones }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection

