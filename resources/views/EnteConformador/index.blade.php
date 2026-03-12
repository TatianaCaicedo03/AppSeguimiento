@extends('layouts.app')

@section('content')
    <h1>listado de Ente Conformador</h1>
    <table border="1">

        <thead>

        <a href="{{route('Enteconformador.create')}}">REGISTRAR </a><br>
        <tr>
            <th>NIS</th>
            <th>Tdoc</th>
            <th>NumeroDoc</th>
            <th>Nombres</th>
            <th>apellidos</th>
            <th>Direccion</th>
            <th>correoInstitucional</th>

        </thead>
        </form>
        <tbody>
        @foreach($Enteconformador as $enteconform)
            <tr>
                <td>{{$enteconform ->NIS}}</td>
                <td>{{$enteconform->Tdoc }}</td>
                <td>{{$enteconform ->NumeroDoc}}</td>
                <td>{{$enteconform ->Nombres}}</td>
                <td>{{$enteconform ->apellidos}}</td>
                <td>{{$enteconform ->Direccion}}</td>
                <td>{{$enteconform ->correoInstitucional}}</td>

                <td> <a href="{{ route('Enteconformador.edit', $enteconform->NIS ) }}">Editar</a><br>
                    <a href="{{ route('Enteconformador.show', $enteconform->NIS ) }}">Ver</a>

                    <form action="{{ route('Enteconformador.destroy', $enteconform->NIS) }}" method="POST">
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
