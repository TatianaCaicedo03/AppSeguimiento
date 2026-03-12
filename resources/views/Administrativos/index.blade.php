
@extends('layouts.app')

@section('content')
    <h1>Lista de roles Administrativos</h1>
    <table border="1">

        <thead>

        <a href="{{route('Administrativos.create')}}">REGISTRAR ROL ADMINISTRATIVO</a><br>
        <tr>
            <th>NIS</th>
            <th>Descripcion</th>

        </tr>

        </thead>
        </form>
        <tbody>
        @foreach($Administrativos as $Administrativo)
            <tr>
                <td>{{$Administrativo ->NIS}}</td>
                <td>{{$Administrativo->Descripcion }}</td>
                <td> <a href="{{ route('Administrativos.edit', $Administrativo->NIS ) }}">Editar</a><br>
                    <a href="{{ route('Administrativos.show', $Administrativo->NIS ) }}">Ver</a>

                    <form action="{{ route('Administrativos.destroy', $Administrativo->NIS) }}" method="POST">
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


