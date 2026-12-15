<?php

namespace App\Http\Controllers;

use App\Models\Empleat;

class EmpleatController extends Controller
{
    public function index()
    {
        $empleats = Empleat::orderBy('nom')->get();

        return view('empleats.index', compact('empleats'));
    }
}