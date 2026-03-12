<?php  /** @noinspection PhpInconsistentReturnPointsInspection */

namespace App\Http\Controllers;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use App\Models\aprendices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class AprendicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Aprendices = aprendices::all();
        return view('Aprendices.index',compact('Aprendices'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Aprendices.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $v=Validator::make($request->all(),[
            'Tdoc'=>['required'],
            'NumeroDoc' => ['required'],
            'Nombres' => ['required'],
            'apellidos' => ['required'],
            'Direccion' => ['required'],
            'correoInstitucional' => ['required'],
            'correoPeronal' => ['required'],
            'telefono' => ['required'],
            'sexo' => ['required'],
            'fechaNac' => ['required'],
            'nis_rol' => ['required'],
            'Contrasena' => ['required'],
        ]);

        if ($v->fails()) {
            return back()->with('errors', $v->errors());
        }

        try {

            $input = $request->all();
            aprendices::create($input);




            return back()->with('success','Aprenzis creado');

        }catch (\Exception $e){

            return back()->with('error','Error al crear Aprendiz' . $e->getMessage());}

    }

    /**
     * Display the specified resource.
     */
    public function show( $NIS)
    {
        $aprendiz = aprendices::findOrFail($NIS);

        //dd($rol);
        return view('Aprendices.show', compact('aprendiz'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($NIS)
    {
        $aprendiz = aprendices::findOrFail($NIS);
        return view('Aprendices.edit', compact('aprendiz'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $NIS)
    {
        $aprendiz = aprendices::findOrFail($NIS);
        $aprendiz->update([
           'Tdoc' => $request->Tdoc,
            'NumeroDoc' => $request->NumeroDoc,
            'Nombres' => $request->Nombres,
            'apellidos' => $request->apellidos,
            'Direccion' => $request->Direccion,
            'correoInstitucional' => $request->correoInstitucional,
            'correoPeronal' => $request->correoPeronal,
            'Telefono' => $request->Telefono,
            'sexo' => $request->sexo,
            'fechaNac' => $request->fechaNac,
            'nis_rol' => $request->nis_rol,
            'Contrasena' => $request->Contrasena

        ]);

        return redirect()->route('Aprendices.index')
            ->with('success', 'Datos del aprendiz actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($NIS)
    {
        $aprendiz = aprendices::findOrFail($NIS);
        $aprendiz->delete();

        return redirect()->route('Aprendices.index')
            ->with('success', 'Aprendiz eliminado correctamente');
    }
}
