@extends('layouts.app')

@section('title', 'Gestión de Seguimiento')

@section('content')


    <div class="sidebar">

        <h4>SIS PANEL</h4>

        <a href="#">🏠 Inicio</a>
        <a href="{{ route('regionales.index') }}">🏢 Regionales</a>
        <a href="{{ route('Programa.index') }}">📚 Programas</a>
        <a href="{{ route('Administrativos.index') }}">👨‍💼 Roles</a>
        <a href="{{ route('Aprendices.index') }}">🎓 Aprendices</a>
        <a href="{{ route('Enteconformador.index') }}">🏛 Ente Conformador</a>

    </div>


    <!-- CONTENIDO -->

    <div class="main-content">

        <h3>Cantidad de Registros</h3>

        <div class="row g-3 mt-3">

            <div class="col-md-3">
                <div class="card-box">
                    <div class="card-icon bg1">👤</div>
                    <div>
                        <strong>Regionales</strong>
                        <br>
                        {{$totalRegionales}}
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-box">
                    <div class="card-icon bg2">📂</div>
                    <div>
                        <strong>Programas</strong>
                        <br>
                        {{$totalProgramas}}
                   </div>
               </div>
           </div>

           <div class="col-md-3">
               <div class="card-box">
                   <div class="card-icon bg3">🎓</div>
                   <div>
                       <strong>Aprendices</strong>
                       <br>
                        {{$totalAprendices }}
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-box">
                    <div class="card-icon bg4">🏛</div>
                    <div>
                        <strong>Entes</strong>
                        <br>
                        {{$totalEntes }}
                    </div>
                </div>
            </div>

        </div>

    </div>

    @endsection

