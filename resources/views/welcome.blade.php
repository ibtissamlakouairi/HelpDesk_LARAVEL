<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Plateforme Help Desk UM6P</title>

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

        .auth-buttons .btn-outline-primary {
            color: var(--um6p-red);
            border-color: var(--um6p-red);
        }

        .auth-buttons .btn-outline-primary:hover {
            background-color: var(--um6p-red);
            color: white;
        }

        .auth-buttons .btn-primary {
            background-color: var(--um6p-red);
            border-color: var(--um6p-red);
        }

        .auth-buttons .btn-primary:hover {
            background-color: var(--um6p-red-dark);
            border-color: var(--um6p-red-dark);
        }

        .hero-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }

        .hero-content {
            max-width: 800px;
        }

        .logo-container {
            margin-bottom: 2rem;
        }

        .logo {
            max-width: 180px;
            height: auto;
        }

        .main-title {
            font-size: 3rem;
            font-weight: 600;
            color: var(--um6p-red);
            margin-bottom: 1rem;
        }

        .subtitle {
            font-size: 1.5rem;
            color: #666;
            margin-bottom: 2rem;
        }

        .cta-button {
            background-color: var(--um6p-red);
            border-color: var(--um6p-red);
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .cta-button:hover {
            background-color: var(--um6p-red-dark);
            border-color: var(--um6p-red-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .footer {
            background-color: white;
            padding: 1rem;
            text-align: center;
            font-size: 0.9rem;
            color: #666;
            border-top: 1px solid #eee;
        }

        @media (max-width: 768px) {
            .main-title {
                font-size: 2.5rem;
            }

            .subtitle {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/um6p_wordmark_(2024).svg') }}" alt="UM6P Logo" height="60">
        </a>

        @if (Route::has('login'))
        <div class="auth-buttons ms-auto">
            @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
            @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Connexion</a>
            @if (Route::has('register'))
            <a href="{{ route('register') }}" class="btn btn-primary">Inscription</a>
            @endif
            @endauth
        </div>
        @endif
    </div>
</nav>

<div class="hero-section">
    <div class="hero-content">
        <div class="logo-container">
            <img src="{{ asset('images/um6p_wordmark_(2024).svg') }}" alt="UM6P Logo" height="150">
        </div>
        <h1 class="main-title">Plateforme Help Desk</h1>
        <p class="subtitle">Suivi et gestion de demande de maintenance</p>
        @guest
        <a href="{{ route('login') }}" class="btn btn-primary cta-button">Commencer</a>
        @else
        <a href="{{ url('/dashboard') }}" class="btn btn-primary cta-button">Accéder au tableau de bord</a>
        @endguest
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
