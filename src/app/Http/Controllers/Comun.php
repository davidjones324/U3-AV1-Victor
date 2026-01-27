<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Comun extends Controller
{
    public function index()
    {
        $nombres1 = ["Ana", "Luis", "Carlos"];
        $nombres2 = ["Ana", "Jose", "Lucia"];
        return view('Comun', compact('nombres1', 'nombres2'));
    }

    public function saludo($id)
    {
        $nombres = ["Ana", "Luis", "Carlos"];
        if (isset($nombres[$id])) {
            return "Hola " . $nombres[$id];
        } else {
            return "Nombre no encontrado";
        }
    }

}
