<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;

class AlunoController extends Controller
{

    function index()
    {
        $dados = Aluno::all(); // é igual a SELECT * from aluno

        //dd($dados);

        return view('aluno.list', ['dados' => $dados]);
    }

    function create()
    {
        /*  Aluno::create([
            'nome' => 'João',
            'cpf' => '123.456.789-00',
            'telefone' => '123456789'
        ]);
*/
        return view('aluno.form');
    }

    function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'cpf' => 'required',

        ], [
            'nome' => 'é obrigatório',
            'cpf' => "é obrigatório",
        ]);

        //dd($request->all());

        Aluno::create([
            'nome' => $request->nome,
            'cpf' => $request->cpf,
            'telefone' => $request->telefone
        ]);
        //Aluno::create($request->all());
        return redirect(to: 'aluno');
    }
}
