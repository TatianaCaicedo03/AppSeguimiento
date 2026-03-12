<?php /** @noinspection PhpInconsistentReturnPointsInspection */

namespace App\Http\Controllers;

use App\Models\regionales;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegionalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //dd("tatiana");
        $regionales = Regionales::all();
        //dd($regionales);
    return view('regionales.index',compact('regionales'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //dd("Crear");
        return view('regionales.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $v=Validator::make($request->all(),[

            'codigo' => ['required'],
            'Denominacion' => ['required'],
            'Observaciones' => ['required'],
           'cli_anexo_camara'=>['required']]);


        if ($v->fails()) {
            return back()->with('errors', $v->errors());
        }

        try {


            //$cli_anexo_camara = 'cam_'.$request['codigo'].'.'.$request->file('cli_anexo_camara')->Extension();
            $cli_anexo_camara = 'camara_'.$request['codigo'].'.'.$request->file('cli_anexo_camara')->Extension();
            $archivo = $request->file('cli_anexo_camara')->move(public_path('/uploads/regionalesCamara'), $cli_anexo_camara);
            //dd($cli_anexo_camara);
            $input = $request->all();
            $input['codigo']=$input['codigo'];
            $input['Denominacion'] =$input['Denominacion'];
            $input['Observaciones'] =$input['Observaciones'];
            $input['cli_anexo_camara']=$cli_anexo_camara;


            regionales::create($input);
            return back()->with('success','Regional creada');

        }catch (\Exception $e){
            return back()->with('error','Error al crear regional');}

    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $regionales = Regionales::findOrFail($id);
        return view('regionales.show', compact('regionales'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $regionales = Regionales::findOrFail($id);
        return view('regionales.edit', compact('regionales'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $regionales = regionales::findOrFail($id);

        $regionales->update([
            'codigo' => $request->codigo,
            'Denominacion' => $request->Denominacion,
            'Observaciones' => $request->Observaciones
        ]);

        return redirect()->route('regionales.index')
            ->with('success', 'Regional actualizada correctamente');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($NIS)
    {
        $regional = regionales::findOrFail($NIS);
        $regional->delete();

        return redirect()->route('regionales.index')
            ->with('success', 'Regional eliminada correctamente');

    }
}
