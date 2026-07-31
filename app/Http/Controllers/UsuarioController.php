<?php

namespace App\Http\Controllers;
use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{

    public function index()
    {
        return response()->json(Usuario::all());
    }


    public function store(Request $request)
    {
        $request->validate([
            "nome"=> "required|string|min:3|max:255",
            "telefone"=> "required|string",
            "email"=> 'required|email|max:80|unique:usuarios,email',
        ]);

        $usuario = Usuario::create($request->all());
        return response()->json($usuario, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Usuario $id)
    {
        return response() -> json($id);
    }



    public function update(Request $request, Usuario $usuario)
    {
        $request -> validate([
            "nome"=> "sometimes|required|string|max:255",
            "email"=> "nullable|string",
            "telefone"=> "sometimes|string",
        ]);

        $usuario -> update($request-> all());
        return response()-> json($usuario);
    }

    
    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        return response()->json(null, 204);
    }
}
