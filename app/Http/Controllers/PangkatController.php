<?php

namespace App\Http\Controllers;

use App\Models\Pangkat;

class PangkatController extends Controller
{
    public function index()
    {
        $data = Pangkat::orderBy('kdgol', 'desc')->get();
        return view('Backend.Pangkat.index', [
            'data' => $data
        ]);
    }
}
