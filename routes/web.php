<?php
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

//O arquivo web.php define 4 rotas pra gerenciar as tasks
//A rota GET '/' faz que a pagina inicial ja mostre a lista de tarefa
//A rota POST '/tasks' é usada para criar uma nova tarefa
//A rota PUT '/tasks/{task}' é usada para atualizar uma tarefa existente
//A rota DELETE '/tasks/{task}' é usada para excluir uma tarefa existente
//As rotas direcionam para o metodo especifico do TaskController