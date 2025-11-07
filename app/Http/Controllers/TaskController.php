<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::with('user')->latest()->get();
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $quote = null;
        
        try {
            $response = Http::timeout(10)->get('https://api.quotable.io/random', [
                'tags' => 'wisdom',
            ]);
            
            if ($response->successful()) {
                $quoteData = $response->json();
                $quote = [
                    'content' => $quoteData['content'],
                    'author' => $quoteData['author'],
                ];
            }
        } catch (\Exception $e) {
            Log::error('Erro ao buscar citação: ' . $e->getMessage());
            $quote = [
                'content' => 'A persistência é o caminho do êxito.',
                'author' => 'Charles Chaplin'
            ];
        }
        
        return view('tasks.create', compact('quote'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255|min:3',
            'description' => 'nullable|string|max:1000',
        ], [
            'title.required' => 'O título da tarefa é obrigatório.',
            'title.min' => 'O título deve ter pelo menos 3 caracteres.',
            'title.max' => 'O título não pode ter mais de 255 caracteres.',
            'description.max' => 'A descrição não pode ter mais de 1000 caracteres.'
        ]);

        $task = $request->user()->tasks()->create($validatedData);

        return redirect()->route('tasks.index')
                         ->with('success', "Tarefa '{$task->title}' criada com sucesso!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if (auth()->id() !== $task->user_id) {
            return redirect()->back()
                             ->with('error', 'Você não tem permissão para excluir esta tarefa!');
        }

        $taskTitle = $task->title;
        $task->delete();

        return redirect()->back()
                         ->with('success', "Tarefa '{$taskTitle}' excluída com sucesso!");
    }

    public function userTasks(User $user)
    {
        $tasks = $user->tasks()->latest()->get();
        return view('tasks.user-index', compact('tasks', 'user'));
    }
}
