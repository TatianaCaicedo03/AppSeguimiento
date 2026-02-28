<?php

namespace App\Http\Controllers;

use App\Models\centrosdeformacion;
use App\Models\programadeformacion;
use Illuminate\Http\Request;

class CentrosdeformacionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param $centrosdeformacion
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\View\View|object
     */
    public function index($centrosdeformacion)
    { $Centrosdeformacion=Centrosdeformacion::all();
        add ($centrosdeformacion);
        return view('centrosdeformacion.index',compact('Centrosdeformacion'));

        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
