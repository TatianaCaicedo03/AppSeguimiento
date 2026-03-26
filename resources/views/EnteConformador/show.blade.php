
@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">ENTE CONFORMADOR</h5>
                        <a href="{{ route('Enteconformador.edit', $enteconform->NIS) }}" class="btn btn-light btn-sm">Editar</a>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-6">
                            <strong>Tipo documento:</strong> {{ $enteconform->FK_Tdoc }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Numero de documento:</strong> {{ $enteconform->NumeroDoc }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Nombres:</strong> {{ $enteconform->Nombres }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Apellidos:</strong> {{ $enteconform->apellidos }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Dirección:</strong> {{ $enteconform->Direccion }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Correo Institucional:</strong> {{ $enteconform->correoInstitucional }}
                        </div>

                            <strong>Id del Rol:</strong> {{ $aprendiz->FK_nis_rol }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Contraseña:</strong> {{ $aprendiz->Contrasena }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a href="{{ route('Enteconformador.index') }}">Volver</a>
    </div>
@endsection
