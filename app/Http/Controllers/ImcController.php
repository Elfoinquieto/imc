<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ImcController extends Controller
{
    public function form(){
        return view('ImcForm');
    }

    public function resposta(Request $request){
        $peso = $request->peso;
        $altura = $request->altura;
        $resposta = $peso / ($altura ^ 2);
        $resposta = round($resposta);
        return view('resposta', compact('resposta'));
    }
}
