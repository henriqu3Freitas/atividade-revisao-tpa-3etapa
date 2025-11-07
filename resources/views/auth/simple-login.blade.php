<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistema de Tarefas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h4>🔐 Fazer Login</h4>
                    </div>
                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Senha</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Lembrar de mim</label>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">Entrar</button>
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            <p>Não tem uma conta? <a href="{{ route('register') }}">Criar Conta</a></p>
                        </div>

                        <div class="alert alert-info mt-3">
                            <strong>Contas de teste:</strong><br>
                            📧 joao@teste.com | 🔑 password<br>
                            📧 maria@teste.com | 🔑 password
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>