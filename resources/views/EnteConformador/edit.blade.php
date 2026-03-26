<!DOCTYPE html>
<html>
<head>
    <title>Editar Ente Conformador</title>
</head>
<body>

<h2>Editar</h2>

<form action="{{ route('Enteconformador.update', $enteconform->NIS) }}" method="POST">
    @csrf
    @method('PUT')

    <label>NIS</label><br>
    <input type="number" name="NIS" value="{{ $enteconform->NIS }}" required>
    <br><br>

    <label>Tdoc</label><br>
    <input type="text" name="FK_Tdoc" value="{{ $enteconform->FK_Tdoc }}" required>
    <br><br>

    <label>NumeroDoc</label><br>
    <input type="number" name="NumeroDoc" value="{{ $enteconform->NumeroDoc }}" required>
    <br><br>

    <label>Nombres</label><br>
    <input type="text" name="Nombres" value="{{ $enteconform->Nombres }}" required>
    <br><br>

    <label>apellidos</label><br>
    <input type="text" name="apellidos" value="{{ $enteconform->apellidos }}" required>
    <br><br>

    <label>Direccion</label><br>
    <input type="text" name="Direccion" value="{{ $enteconform->Direccion }}" required>
    <br><br>

    <label>correoInstitucional</label><br>
    <input type="text" name="correoInstitucional" value="{{ $enteconform->correoInstitucional }}" required>
    <br><br>
    <br><br>

    <label>ID DEL ROL</label><br>
    <input type="text" name="FK_nis_rol" value="{{ $aprendiz->FK_nis_rol }}" required>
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
