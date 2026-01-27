<?php

namespace App\Http\Controllers;

use App\Models\tareas_modelo;
use Illuminate\Http\Request;

class tareas_controles extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
       $tareas_modelo = tareas::all();
       return view('tareas.index', compact('tareas_modelo'));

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
    public function show(tareas_modelo $tareas_modelo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tareas_modelo $tareas_modelo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, tareas_modelo $tareas_modelo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tareas_modelo $tareas_modelo)
    {
        //
    }
}
