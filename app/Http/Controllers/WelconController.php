<?php

namespace App\Http\Controllers;

use App\Models\aprendices;
use App\Models\enteconformador;
use App\Models\programadeformacion;
use App\Models\regionales;
use Illuminate\Http\Request;

class WelconController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalRegionales = regionales::count ();
        $totalProgramas = programadeformacion::count();
        $totalAprendices = aprendices::count();
        $totalEntes = enteconformador::count();

        return view('welcome', compact(
            'totalRegionales',
            'totalProgramas',
            'totalAprendices',
            'totalEntes'
        ));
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
