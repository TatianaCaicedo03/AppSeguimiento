@extends('layouts.app')

@section('content')
    <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>


</head>
<body>

<div class="login-box">
    <h2>Iniciar Sesión</h2>

    {{-- Mensaje de error --}}
    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="input-group">
            <input type="text" name="cedula" placeholder="Cédula" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Contraseña" required>
        </div>

        <button type="submit">Ingresar</button>
    </form>
</div>

</body>
</html>




@endsection
