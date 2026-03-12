
@extends('layouts.app')

@section('content')
    <h1>Lista de Regionales</h1>
    <table border="1">

        <thead>

        <a href="{{route('regionales.create')}}">REGISTRAR REGIONAL</a><br>
        <tr>
            <th>NIS</th>
            <th>codigo</th>
            <th>Denominacion</th>
            <th>Observaciones</th>
            <th>File</th>
            <th>Registro</th>
            <th>Acción</th>
        </tr>

        </thead>
        </form>
        <tbody>
        @foreach($regionales as $regional)
            <tr>
                <td>{{$regional ->NIS}}</td>
                <td>{{$regional->codigo }}</td>
                <td>{{$regional->Denominacion }}</td>
                <td>{{$regional->Observaciones }}</td>
                <td> <a href="{{asset('uploads/regionalesCamara/'.$regional->cli_anexo_camara) }}"> VER DOCUMENTO</a></td>
                <td> <a href="{{ route('regionales.edit', $regional->NIS ) }}">Editar</a><br>
                    <a href="{{ route('regionales.show', $regional->NIS ) }}">Ver</a>

                    <form action="{{ route('regionales.destroy', $regional->NIS) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" CLASS="btn-danger"
                                onclick="return confirm('¿Seguro que deseas eliminar este registro?')">
                            Eliminar
                        </button>
                </td>




            </tr>

        @endforeach
        </tbody>
    </table>
@endsection


