<?php /** @noinspection PhpInconsistentReturnPointsInspection */

namespace App\Http\Controllers;

use App\Models\administrativos;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdministrativosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Administrativos = administrativos::all();

        return view('Administrativos.index', compact('Administrativos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Administrativos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $v=Validator::make($request->all(),[

            'NIS' => ['required'],
            'Descripcion'=>['required']]);


        if ($v->fails()) {
            return back()->with('errors', $v->errors());
        }

        try {

            $input = $request->all();
            $input['NIS']=$input['NIS'];
            $input['Descripcion'] =$input['Descripcion'];

            Administrativos::create($input);
            return back()->with('success','rol administrativo creado');

        }catch (\Exception $e){

            return back()->with('error','Error al crear rol administrativo' . $e->getMessage());}

    }

    /**
     * Display the specified resource.
     */
    public function show($NIS)
    {
      $rol = administrativos::findOrFail($NIS);

      //dd($rol);
        return view('Administrativos.show', compact('rol'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $NIS)
    {
        $administrativos = administrativos::findOrFail($NIS);
        return view('Administrativos.edit', compact('administrativos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $NIS)
    {
        $admistrativos = administrativos::findOrFail($NIS);

        $admistrativos->update([
            'NIS' => $request->NIS,
            'Descripcion' => $request->Descripcion
        ]);

        return redirect()->route('Administrativos.index')
            ->with('success', 'Rol Admin actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $NIS)
    {
        $admistrativos = administrativos::findOrFail($NIS);
        $admistrativos->delete();

        return redirect()->route('Administrativos.index')
            ->with('success', 'Rol admin eliminado correctamente');

    }
}
