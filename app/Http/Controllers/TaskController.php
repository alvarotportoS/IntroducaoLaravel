<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderByDesc('id')->get();
        return view('tasks.index', compact('tasks'));
    }
//Busca todas as tasks no banco de dados,ordenando da mais nova pra mais velha e entrega os dados pra view
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        Task::create([
            'title' => $validated['title'],
            'done' => false,
        ]);

        return redirect()->route('tasks.index');
    }

//Recebe os dados digitados pelo usuario para criar uma nova tarefa, valida os dados e salva no banco de dados, depois redireciona para a pagina inicial   

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'done' => ['nullable'],
        ]);

        $task->update([
            'title' => $validated['title'],
            'done' => $request->has('done'),
        ]);

        return redirect()->route('tasks.index');
    }

//Recebe os dados para atualizar uma tarefa que já existe. Ele atualiza o título e verifica se a caixinha de concluído (done) foi marcada antes de salvar no banco.

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index');
    }
}

//Encontra a tarefa específica no banco de dados, apaga ela e devolve o usuário para a lista inicial."

//O TaskController é responsavel por processar a logica do CRUD de Tasks
