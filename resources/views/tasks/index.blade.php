<!DOCTYPE html>
<html>
<head>
    <title>Lista de Tarefas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>📋 Lista de Tarefas</h1>
                    <div>
                        @auth
                            <a href="{{ route('tasks.create') }}" class="btn btn-primary me-2">
                                ➕ Nova Tarefa
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary">Sair</button>
                            </form>
                        @else
                            <a href="{{ route('simple.login') }}" class="btn btn-success me-2">🔐 Login</a>
                            <a href="{{ route('simple.register') }}" class="btn btn-primary">📝 Registrar</a>
                        @endauth
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        ⚠️ {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @guest
                    <div class="alert alert-info">
                        <h5>👋 Bem-vindo ao Sistema de Tarefas!</h5>
                        <p class="mb-2">Para criar e gerenciar suas tarefas, você precisa estar logado.</p>
                        <p class="mb-0">
                            <strong>Contas de teste disponíveis:</strong><br>
                            📧 joao@teste.com | 🔑 password<br>
                            📧 maria@teste.com | 🔑 password
                        </p>
                    </div>
                @endguest
                
                @if($tasks->count() > 0)
                    <div class="row">
                        @foreach($tasks as $task)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $task->title }}</h5>
                                        <p class="card-text text-muted">
                                            {{ Str::limit($task->description, 100) }}
                                        </p>
                                        <small class="text-muted">
                                            Por: {{ $task->user->name }} | {{ $task->created_at->format('d/m/Y H:i') }}
                                        </small>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        @if(auth()->id() === $task->user_id)
                                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">
                                                    🗑️ Excluir
                                                </button>
                                            </form>
                                        @else
                                            <small class="text-muted">Tarefa de outro usuário</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <h5>📭 Nenhuma tarefa encontrada</h5>
                        <p class="mb-0">Ainda não há tarefas criadas.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@foreach($tasks as $task)
    <div class="task-item">
        <h3>{{ $task->title }}</h3>
        <p>{{ $task->description }}</p>
    </div>
@endforeach
