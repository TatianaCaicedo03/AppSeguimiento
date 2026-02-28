<!DOCTYPE html>
<html>
<head>
    <title>Editar Regional</title>
</head>
<body>

<h2>Editar</h2>

<form action="{{ route('regionales.update', $regionales->NIS) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Codigo</label><br>
    <input type="number" name="codigo" value="{{ $regionales->codigo }}" required>
    <br><br>

    <label>Denominación</label><br>
    <input type="text" name="Denominacion" value="{{ $regionales->Denominacion }}" required>
    <br><br>

    <label>Observaciones</label><br>
    <input type="text" name="Observaciones" value="{{ $regionales->Observaciones }}">
    <br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ route('regionales.index') }}">Volver</a>

</body>
</html>


