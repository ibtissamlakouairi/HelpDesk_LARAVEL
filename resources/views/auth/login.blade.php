<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Connexion - Plateforme Help Desk UM6P</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Styles -->
    <style>
        :root {
            --um6p-red: #9D0208; /* Rouge foncé pour UM6P */
            --um6p-red-light: #d00a16;
            --um6p-red-dark: #7a0106;
            --light-bg: #f8f9fa;
            --dark-text: #333333;
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            padding: 2rem;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            max-width: 120px;
            height: auto;
        }

        .login-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--um6p-red);
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 500;
            color: var(--dark-text);
        }

        .form-control:focus {
            border-color: var(--um6p-red);
            box-shadow: 0 0 0 0.25rem rgba(157, 2, 8, 0.25);
        }

        .form-check-input:checked {
            background-color: var(--um6p-red);
            border-color: var(--um6p-red);
        }

        .btn-primary {
            background-color: var(--um6p-red);
            border-color: var(--um6p-red);
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--um6p-red-dark);
            border-color: var(--um6p-red-dark);
        }

        .forgot-password {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .forgot-password:hover {
            color: var(--um6p-red);
            text-decoration: underline;
        }

        .validation-error {
            color: var(--um6p-red);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .status-message {
            background-color: #d1e7dd;
            color: #0f5132;
            padding: 0.75rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .footer {
            background-color: white;
            padding: 1rem;
            text-align: center;
            font-size: 0.9rem;
            color: #666;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/um6p_wordmark_(2024).svg') }}" alt="UM6P Logo" height="60">
        </a>
    </div>
</nav>

<div class="login-container">
    <div class="login-card">
        <div class="logo-container">
            <img src="{{ asset('images/logo1.png') }}" alt="UM6P Logo" height="60">
        </div>

        <h1 class="login-title">Connexion à la plateforme</h1>

        @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if (session('status'))
        <div class="status-message">
            {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                <label class="form-check-label" for="remember_me">Se souvenir de moi</label>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                @if (Route::has('password.request'))
                <a class="forgot-password" href="{{ route('password.request') }}">
                    Mot de passe oublié?
                </a>
                @endif

                <button type="submit" class="btn btn-primary">
                    Connexion
                </button>
            </div>

            <div class="text-center mt-4">
                <p class="mb-0">Vous n'avez pas de compte? <a href="{{ route('register') }}" class="forgot-password">Inscrivez-vous</a></p>
            </div>
        </form>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p class="mb-0">&copy; {{ date('Y') }} Université Mohammed VI Polytechnique. By Ibtissam LAKOUAIRI</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
