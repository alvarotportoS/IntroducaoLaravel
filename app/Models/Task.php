<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    
    protected $fillable = ['title', 'done'];
}

// O model Task é a representaçao da tabela das tarefas do banco dedados.
//A propriedade $fillable é uma medida de segurança do laravel para que nao sejam quaisquer clunas que possam ser preenchidas
//Neste caso, apenas os campos title (título) e done (concluído) podem ser salvos em massa."