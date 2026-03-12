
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

    <form method="post" action ="{{route('Aprendices.store')}}">
        @csrf {{-- Token de seguridad obligatorio en Laravel --}}
        <input type="hidden" name="NIS" value=''{{csrf_token()}}">


        <!-- Botón desplegable (Select) -->
        <div class="form-group">
            <label for="Tdoc">Tipo de documento</label>
            <select class="form-control" id="Tdoc" name="Tdoc">
                <option value="1">Cedula Ciudadania </option>
                <option value="2">Tarjeta de identidad </option>
                <option value="3"> Pasaporte </option>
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

        <label for="correoPeronal">correo Personal:</label>
        <input type="text" name="correoPeronal" id="correoPeronal" required>

        <label for="telefono">telefono:</label>
        <input type="text" name="telefono" id="telefono" required>



        <select class="form-control" id="sexo" name="sexo">
            <option value="sexo">Seleccine Genero</option>
            <option value="1">Masculino</option>
            <option value="0">Femenino</option>
        </select>

        <label for="fechaNac">fechaNac:</label>
        <input type="date" name="fechaNac" id="fechaNac" required>

        <label for="nis_rol">ID DEL ROL:</label>
        <input type="number" name="nis_rol" id="nis_rol" required>

        <label for="Contrasena">Contrasena:</label>
        <input type="text" name="Contrasena" id="Contrasena" required>

        <button type="submit">Enviar</button>

    </form>


    <a href="{{route('Aprendices.index')}}">VOLVER</a>
@endsection
