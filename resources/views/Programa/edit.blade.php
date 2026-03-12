<!DOCTYPE html>
<html>
<head>
    <title>Editar Regional</title>
</head>
<body>

<h2>Editar</h2>

<form action="{{ route('Programa.update', $programadeformacion->NIS) }}" method="POST">
    @csrf
    @method('PUT')


    <label>Denominación</label><br>
    <input type="text" name="Denominacion" value="{{ $programadeformacion->Denominacion }}" required>
    <br><br>

    <label>Observaciones</label><br>
    <input type="text" name="Observaciones" value="{{ $programadeformacion->Observaciones }}">
    <br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="{{ route('Programa.index') }}">Volver</a>

</body>
</html>
