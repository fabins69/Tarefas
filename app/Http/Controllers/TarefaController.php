<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
     public function index() {
         $tarefas = Tarefa::all();

            return response()->json($tarefas);
     }
     public function store(Request $request) {
            $tarefa = Tarefa::create([
                'nome' => $request->nome,
                'data_hora' => $request->data_hora,
                'descricao' => $request->descricao
            ]);

            return response()->json($tarefa);
        }
         public function update(Request $request) {
            //buscar a tarefa pelo id
            $tarefa = Tarefa::find($request->id);

            //verificar se encontrou a tarefa
            if ($tarefa == null) {
                return response()->json(['erro' => 'Tarefa não encontrada']);
            }
            
            //verificar se o campo existe na request
            if(isset($request->nome)){
                $tarefa->nome = $request->nome;
            }
            if(isset($request->data_hora)){
                $tarefa->data_hora = $request->data_hora;
            }
            if(isset($request->descricao)){
                $tarefa->descricao = $request->descricao;
            }

            //atualizar os dados da tarefa
            $tarefa->update();
            
            //retornar a tarefa atualizada
            return response()->json(['mensagem' => 'atualizada']);
        }   
        public function show($id) {
            //pesquisar a tarefa pelo id
            $tarefa = Tarefa::find($id);
            //verificar se encontrou a tarefa
            if ($tarefa == null) {
                return response()->json(['erro' => 'Tarefa não encontrada']);
            }
            //retornar a tarefa encontrada
            return response()->json($tarefa);
        }
        public function delete($id) {
            
            //pesquisar a tarefa pelo id
            $tarefa = Tarefa::find($id);
            //verificar se encontrou a tarefa
            if ($tarefa == null) {
                return response()->json(['erro' => 'Tarefa não encontrada']);
            }
            //deletar a tarefa
            $tarefa->delete();
            //retornar a mensagem de sucesso
            return response()->json(['mensagem' => 'Tarefa deletada com sucesso']);
        }
        
       
}
