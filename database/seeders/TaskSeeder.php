<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // Criar usuários de teste
        $user1 = User::create([
            'name' => 'João Silva',
            'email' => 'joao@teste.com',
            'password' => bcrypt('password'),
        ]);

        $user2 = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@teste.com',
            'password' => bcrypt('password'),
        ]);

        // Criar tarefas para o usuário 1
        $user1->tasks()->create([
            'title' => 'Estudar Laravel',
            'description' => 'Aprender sobre controllers, models e views no Laravel'
        ]);

        $user1->tasks()->create([
            'title' => 'Fazer exercícios de PHP',
            'description' => 'Praticar programação orientada a objetos'
        ]);

        // Criar tarefas para o usuário 2
        $user2->tasks()->create([
            'title' => 'Revisar banco de dados',
            'description' => 'Estudar relacionamentos e migrations'
        ]);

        $user2->tasks()->create([
            'title' => 'Implementar API REST',
            'description' => 'Criar endpoints para CRUD de tarefas'
        ]);
    }
}