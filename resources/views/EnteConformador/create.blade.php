
@extends('layouts.app')

@section('content')


    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('errors'))
        <div class="alert alert-danger">
            {{ session('errors') }}
        </div>
    @endif

    <form method="post" action ="{{route('Enteconformador.store')}}">
        @csrf {{-- Token de seguridad obligatorio en Laravel --}}
        <input type="hidden" name="NIS" value=''{{csrf_token()}}">

        <label for="NIS">Numero NIS:</label>
        <input type="number" name="NIS" id="NIS" required>
        <!-- Botón desplegable (Select) -->
        <div class="form-group">
            <label for="FK_Tdoc">Tipo de documento</label>
            <select class="form-control" id="FK_Tdoc" name="FK_Tdoc">
                <option value="1">Cedula Ciudadania </option>
                <option value="2">Tarjeta de identidad </option>
                <option value="3"> T.E </option>
            </select>
        </div>

        <label for="NumeroDoc">Numero Documento:</label>
        <input type="number" name="NumeroDoc" id="NumeroDoc" required>

        <label for="Nombres">Nombres:</label>
        <input type="text" name="Nombres" id="Nombres" required>

        <label for="apellidos">apellidos:</label>
        <input type="text" name="apellidos" id="apellidos" required>

        <label for="Direccion">Direccion:</label>
        <input type="text" name="Direccion" id="Direccion" required>

        <label for="correoInstitucional">correo Institucional:</label>
        <input type="text" name="correoInstitucional" id="correoInstitucional" required><br>



        <label for="FK_nis_rol">ID DEL ROL:</label>
        <input type="number" name="FK_nis_rol" id="FK_nis_rol" required>

        <label for="Contrasena">Contrasena:</label>
        <input type="text" name="Contrasena" id="Contrasena" required>

        <button type="submit">Enviar</button>

    </form>


    <a href="{{route('Enteconformador.index')}}">VOLVER</a>
@endsection
