<!DOCTYPE html>
<html lang="en">

<head>
@extends('layouts.app')
<title>GESTION DE SEGUIMIENTO</title>

</head>
<body>
    <h3>BIENVENIDO A NUESTRA APP GESTION Y SEGUIMIENTO</h3>

    <p>PROYECTO.</p>
    <div class="container">
    <div class="FORM">
        <h3>Gestionar Regionales</h3>
        <p>gregar, editar o eliminar  .</p>
    <a href="{{ route('regionales.index') }}">Regionales</a>
        </div>
    </div>

    <div class="container">
<div class="FORM" >
    <h3>Gestionar Programa de formación</h3>
    <p>gregar, editar o eliminar  .</p>
    <a href="{{ route('Programa.index') }}">PROGRAMAS</a>

</div>
    </div>



</body>

</html>
