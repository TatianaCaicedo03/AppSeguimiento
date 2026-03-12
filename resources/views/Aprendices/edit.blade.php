<!DOCTYPE html>
<html>
<head>
    <title>Editar Aprendiz</title>
</head>
<body>

<h2>Editar</h2>

<form action="{{ route('Aprendices.update', $aprendiz->NIS) }}" method="POST">
    @csrf
    @method('PUT')

    <label>NIS</label><br>
    <input type="number" name="NIS" value="{{ $aprendiz->NIS }}" required>
    <br><br>

    <label>Tdoc</label><br>
    <input type="text" name="Tdoc" value="{{ $aprendiz->Tdoc }}" required>
    <br><br>

    <label>NumeroDoc</label><br>
    <input type="text" name="NumeroDoc" value="{{ $aprendiz->NumeroDoc }}" required>
    <br><br>

    <label>Nombres</label><br>
    <input type="text" name="Nombres" value="{{ $aprendiz->Nombres }}" required>
    <br><br>

    <label>apellidos</label><br>
    <input type="text" name="apellidos" value="{{ $aprendiz->apellidos }}" required>
    <br><br>

    <label>Direccion</label><br>
    <input type="text" name="Direccion" value="{{ $aprendiz->Direccion }}" required>
    <br><br>

    <label>correoInstitucional</label><br>
    <input type="text" name="correoInstitucional" value="{{ $aprendiz->correoInstitucional }}" required>
    <br><br>

    <label>correoPeronal</label><br>
    <input type="text" name="correoPeronal" value="{{ $aprendiz->correoPeronal }}" required>
    <br><br>

    <label>sexo</label><br>
    <input type="text" name="sexo" value="{{ $aprendiz->sexo }}" required>
    <br><br>
    <br><br>

    <label>fechaNac</label><br>
    <input type="text" name="fechaNac" value="{{ $aprendiz->fechaNac }}" required>
    <br><br>
    <br><br>

    <label>ID DEL ROL</label><br>
    <input type="text" name="nis_rol" value="{{ $aprendiz->nis_rol }}" required>
    <br><br>
    <br><br>

    <label>CONTRASEÑA</label><br>
    <input type="text" name="Contrasena" value="{{ $aprendiz->Contrasena }}" required>
    <br><br>
    <br><br>

    <br><br>




    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ route('Aprendices.index') }}">Volver</a>

</body>
</html>
