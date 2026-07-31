<?php

namespace App\Http\Controllers;
use App\Models\Usuario;
use App\Models\Evento;
use App\Models\Inscricao;
use Illuminate\Http\Request;

class InscricaoController extends Controller
{

    public function index()
    {
        $inscricoes = Inscricao::with(['usuario', 'evento'])->get();
        return response() -> json($inscricoes);
    }

    public function store(Request $request )
    {
        $request->validate([
            "usuario_id" => "required|integer",
            "evento_id" => "required|integer"
        ]);
          $inscricao = Inscricao::create($request->all());

          return response()->json($inscricao, 201);
    }

   
    public function show(Inscricao $inscricao)
    {
        return response()->json($inscricao);
    }




    public function update(Request $request, Incricao $inscricao)
    {
      $request -> validate([
          "usuario_id"=> 'sometimes|required|integer',
           "evento_id"=> 'sometimes|required|integer'
      ]);

      $inscricao-> update($request-> all());

      return response()->json($inscricao);
    }
  

    public function destroy(Inscricao $inscricao)
    {
        $inscricao ->delete();

        return response()->json(null, 204);
    }
}
