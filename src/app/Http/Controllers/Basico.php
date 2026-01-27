<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Basico extends Controller
{
    //
    public function index()
    {
        return "metod index de Basico";
    }

    public function prueba($id)
    {
        return "metod prueba de Basico con id: " . $id;
    }
    
}
