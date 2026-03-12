@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">INFORMACION APRENDIZ</h5>
                        <a href="{{ route('Aprendices.edit', $aprendiz->NIS) }}" class="btn btn-light btn-sm">Editar</a>
                    </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-6">
                                <strong>Tipo documento:</strong> {{ $aprendiz->Tdoc }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Numero de documento:</strong> {{ $aprendiz->NumeroDoc }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Nombres:</strong> {{ $aprendiz->Nombres }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Apellidos:</strong> {{ $aprendiz->apellidos }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Dirección:</strong> {{ $aprendiz->Direccion }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Correo Institucional:</strong> {{ $aprendiz->correoInstitucional }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Correo Personal:</strong> {{ $aprendiz->correoPeronal }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Teléfono:</strong> {{ $aprendiz->Telefono }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Sexo:</strong> {{ $aprendiz->sexo }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Fecha Nacimiento:</strong> {{ $aprendiz->fechaNac }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Id del Rol:</strong> {{ $aprendiz->nis_rol }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Contraseña:</strong> {{ $aprendiz->Contrasena }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="{{ route('Aprendices.index') }}">Volver</a>
    </div>
@endsection






