<?php

namespace App\Http\Controllers;

use App\Models\programadeformacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class ProgramadeformacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { $programadeformacion = programadeformacion::all();
        return view('Programa.index', compact('programadeformacion'));

    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programadeformacion = programadeformacion::all();
        return view('Programa.create', compact('programadeformacion'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $v=Validator::make($request->all(),[

            'NIS' => ['required'],
            'Denominacion' => ['required'],
            'Observaciones' => ['required']]);


        if ($v->fails()) {
            return back()->with('errors', $v->errors());
        }

        try {


            $input = $request->all();
            $input['NIS']=$input['NIS'];
            $input['Denominacion'] =$input['Denominacion'];
            $input['Observaciones'] =$input['Observaciones'];


            programadeformacion::create($input);
            return back()->with('success','Programa Registrado');

        }catch (\Exception $e){

            return back()->with ('error','Error al crear Programa'.$e->getMessage());}

    }

    /**
     * Display the specified resource.
     */
        public function show(string $NIS)
    {
        $programadeformacion = programadeformacion:: findOrFail($NIS);
        return view('Programa.show', compact('programadeformacion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $programadeformacion = programadeformacion::findOrFail($id);
        return view('Programa.edit', compact('programadeformacion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $programadeformacion = programadeformacion::findOrFail($id);

        $programadeformacion->update([
            'Denominacion' => $request->Denominacion,
            'Observaciones' => $request->Observaciones
        ]);

        return redirect()->route('Programa.index')
            ->with('success', 'Programa de formacion  actualizado correctamente');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($NIS)
    {
    $programadeformacion = programadeformacion:: findOrFail($NIS);
    $programadeformacion->delete();
    return redirect()->route('Programa.index')
        ->with('success', 'Programa eliminado correctamente');
    }

}
