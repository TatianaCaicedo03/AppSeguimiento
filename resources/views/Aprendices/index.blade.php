@extends('layouts.app')

@section('content')
    <h1>Lista de Aprendices</h1>
    <table border="1">

        <thead>

        <a href="{{route('Aprendices.create')}}">REGISTRAR Aprendiz</a><br>
        <tr>
            <th>NIS</th>
            <th>Tdoc</th>
            <th>NumeroDoc</th>
            <th>Nombres</th>
            <th>apellidos</th>
            <th>Direccion</th>
            <th>correoInstitucional</th>
            <th>correoPeronal</th>
            <th>telefono</th>
            <th>sexo</th>
            <th>fechaNac</th>
            <th>nis_rol</th>
            <th>Contrasena</th>
        </thead>
        </form>
        <tbody>
        @foreach($Aprendices as $Aprendiz)
            <tr>
                <td>{{$Aprendiz ->NIS}}</td>
                <td>{{$Aprendiz->Tdoc }}</td>
                <td>{{$Aprendiz ->NumeroDoc}}</td>
                <td>{{$Aprendiz ->Nombres}}</td>
                <td>{{$Aprendiz ->apellidos}}</td>
                <td>{{$Aprendiz ->Direccion}}</td>
                <td>{{$Aprendiz ->correoInstitucional}}</td>
                <td>{{$Aprendiz ->correoPeronal}}</td>
                <td>{{$Aprendiz ->telefono}}</td>
                <td>{{$Aprendiz ->sexo}}</td>
                <td>{{$Aprendiz ->fechaNac}}</td>
                <td>{{$Aprendiz ->nis_rol}}</td>
                <td>{{$Aprendiz ->Contrasena}}</td>

                <td> <a href="{{ route('Aprendices.edit', $Aprendiz->NIS ) }}">Editar</a><br>
                    <a href="{{ route('Aprendices.show', $Aprendiz->NIS ) }}">Ver</a>

                    <form action="{{ route('Aprendices.destroy', $Aprendiz->NIS) }}" method="POST">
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
