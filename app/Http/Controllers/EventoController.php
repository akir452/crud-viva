<?php

namespace App\Http\Controllers;
use App\Models\Evento;
use Illuminate\Http\Request;
class EventoController extends Controller
{
    
    public function index()
    {
        return response()->json(Evento::all());
    }

  
    public function store(Request $request)
    {
        $request->validate([
            "nome" => 'required|string|min:3|max:255',
            "categoria"=> 'required|string|min:3|max:255',
            "descricao"=> 'required|string|min:3|max:400',
            "capacidade"=> 'required|integer|min:1'
        ]);
        $evento = Evento::create($request->all());
        return response()->json($evento, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Evento $id)
    {
        return response()-> json ($id);
    }

  

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Evento $id)
    {
        $request -> validate([
            "nome"=> 'sometimes|required|string|max:255',
            "categoria"=> 'sometimes|required|string|max:255',
            "descricao"=> 'sometimes|required|string|max:400',
            "capacidade"=> 'sometimes|required|integer|min:1'
        ]);

        $id -> update($request-> all());
        return response() -> json($id);
    }

   
    public function destroy(Evento $evento)
    {
        $evento ->delete();
        return response()->json(null, 204);
    }
}
