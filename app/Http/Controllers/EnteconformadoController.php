<?php

namespace App\Http\Controllers;

use App\Models\enteconformador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EnteconformadoController extends Controller
{
    public static function where(string $string, mixed $cedula)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    { $Enteconformador = enteconformador :: all();
        return view('EnteConformador.index', compact('Enteconformador'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
  return view('EnteConformador.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $v = Validator :: make($request->all(), [
            'NIS' => ['required'],
            'Tdoc' => ['required'],
            'NumeroDoc' => ['required'],
            'Nombres' => ['required'],
            'Apellidos' => ['required'],
            'Direccion' => ['required'],
            'CorreoInstitucional' => ['required'],
            'nis_rol' => ['required'],
            'Contrasena' => ['required'],
        ]);
        if ($v->fails()) {
            return back()-> with('errors', $v->errors());
        }
        try {
            $input  = $request->all();
            enteconformador::create($input);

            return back()->with('success', 'Enteconformador guardado');
    } catch (\Exception $e) {
        return back()-> with('error', 'Error al guardar el registro'.$e->getMessage());}
    }

    /**
     * Display the specified resource.
     */
    public function show($NIS)
    {
        $enteconform = enteconformador :: findOrFail($NIS);
        return view('EnteConformador.show', compact('enteconform'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($NIS)
    {
        $enteconform = enteconformador :: findOrFail($NIS);
        return view('EnteConformador.edit', compact('enteconform'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $NIS)
    {
        $enteconform = enteconformador :: findOrFail($NIS);
        $enteconform->update ([
            'NIS' => $request-> $NIS,
            'FK_Tdoc' => $request->FK_Tdoc,
            'NumeroDoc' => $request->NumeroDoc,
            'Nombres' => $request->Nombres,
            'Apellidos' => $request->Apellidos,
            'Direccion' => $request->Direccion,
            'CorreoInstitucional' => $request->CorreoInstitucional,
            'FK_nis_rol' => $request->FK_nis_rol,
            'Contrasena' => $request->Contrasena
        ]);
        return redirect()->route('Enteconformador.index')
            -> with('success', 'Enteconformador actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $NIS)
    {
        $enteconform = enteconformador :: findOrFail($NIS);
    $enteconform-> delete();

    return redirect()->route('Enteconformador.index')
        -> with('success', 'Enteconformador eliminado');

        //
    }
}
