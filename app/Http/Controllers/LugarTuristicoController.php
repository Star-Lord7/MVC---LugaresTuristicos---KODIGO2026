<?php

namespace App\Http\Controllers;

use App\Models\LugarTuristico;

class LugarTuristicoController extends Controller
{
    public function index()
    {
        $lugares = LugarTuristico::todos();

        return view('lugares.index', compact('lugares'));
    }

    public function show(int $id)
    {
        $lugar = LugarTuristico::buscarPorId($id);

        if (!$lugar) {
            abort(404);
        }

        return view('lugares.show', compact('lugar'));
    }
}