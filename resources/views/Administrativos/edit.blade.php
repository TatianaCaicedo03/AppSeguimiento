<!DOCTYPE html>
<html>
<head>
    <title>Editar Rol</title>
</head>
<body>

<h2>Editar</h2>

<form action="{{ route('Administrativos.update', $administrativos->NIS) }}" method="POST">
    @csrf
    @method('PUT')

    <label>NIS</label><br>
    <input type="number" name="NIS" value="{{ $administrativos->NIS }}" required>
    <br><br>

    <label>Descripcion</label><br>
    <input type="text" name="Descripcion" value="{{ $administrativos->Descripcion }}" required>
    <br><br>

    <br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ route('Administrativos.index') }}">Volver</a>

</body>
</html>
