<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;

class EventoController extends Controller
{

    public function index()
    {
        // Procura todos os eventos e ordena pelos mais recentes primeiro
        $eventos = Evento::latest()->get();

        return view('eventos.index', compact('eventos'));
    }


    public function create()
    {
        return view('eventos.create');
    }


    public function store(Request $request)
    {

        $dadosValidados = $request->validate([
            'titulo'      => 'required|max:255',
            'descricao'  => 'required',
            'data'        => 'required|date',
            'localizacao' => 'required',
            'preco'       => 'required|numeric|min:0',
            'categoria'   => 'required'
        ]);


        Evento::create($dadosValidados);


        return redirect('/')->with('mensagem', 'Evento criado com sucesso! 🎉');
    }
}
