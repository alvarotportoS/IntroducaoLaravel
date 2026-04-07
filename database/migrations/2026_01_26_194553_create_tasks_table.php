<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();//Cria a coluna id com indentificação unica que aumenta automaticamente
            $table->string('title');//cria uma coluna de texto varchar para guardar o nome
            $table->boolean('done')->default(false);//cria uma coluna de verdadeiro ou falso,onde toda tarefa criada estará como nao concluida
            $table->timestamps();//
        });
    }

};


