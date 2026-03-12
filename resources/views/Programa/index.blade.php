
@extends('layouts.app')

@section('content')

    <h1>Lista de Programas de formacion</h1>
    <table border="1">
        <thead>
        <a href="{{route('Programa.create')}}">REGISTRAR PROGRAMA</a><br>
        <tr>
            <th>NIS</th>
            <th>Denominacion</th>
            <th>Observaciones</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($programadeformacion as $programadeformacion)
            <tr>
                <td>{{$programadeformacion ->NIS}}</td>
                <td>{{$programadeformacion->Denominacion }}</td>
                <td>{{$programadeformacion->Observaciones }}</td>
                <a>  </a>

                <td> <a href="{{ route('Programa.show', $programadeformacion->NIS ) }}">Ver</a><br>
                 <a href="{{ route('Programa.edit', $programadeformacion->NIS ) }}">Editar</a><br>
                </td>


                <td><form action="{{ route('Programa.destroy', $programadeformacion->NIS) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" CLASS="btn-danger"
                            onclick="return confirm('¿Seguro que deseas eliminar este registro?')">ELIMINAR
                    </button>
                    </form>
                </td>
            </tr>

        @endforeach
        </tbody>
    </table>
@endsection

