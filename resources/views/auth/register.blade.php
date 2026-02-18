<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Inscription - Plateforme Help Desk UM6P</title>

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

        .register-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .register-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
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

        .register-title {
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

        .login-link {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .login-link:hover {
            color: var(--um6p-red);
            text-decoration: underline;
        }

        .validation-error {
            color: var(--um6p-red);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .footer {
            background-color: white;
            padding: 1rem;
            text-align: center;
            font-size: 0.9rem;
            color: #666;
            border-top: 1px solid #eee;
        }

        /* Supprime les flèches du champ number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/um6p_wordmark_(2024).svg') }}" alt="UM6P Logo" height="40">
        </a>
    </div>
</nav>

<div class="register-container">
    <div class="register-card">
        <div class="logo-container">
            <img src="{{ asset('images/logo1.png') }}" alt="UM6P Logo" height="60">
        </div>

        <h1 class="register-title">Créer un compte</h1>

        @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-2">
                <label for="name" class="form-label">Nom complet</label>
                <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            </div>

            <div class="mb-2">
                <label for="telephone" class="form-label">Téléphone</label>
                <input id="telephone" class="form-control" type="number" name="telephone" value="{{ old('telephone') }}" required autocomplete="telephone">
            </div>

            <div class="mb-2">
                <label for="email" class="form-label">Email</label>
                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            </div>

            <div class="mb-2">
                <label for="password" class="form-label">Mot de passe</label>
                <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password">
            </div>

            <div class="mb-2">
                <label for="password_confirmation" class="form-label">Confirmer mot de passe</label>
                <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
            <div class="mb-2 form-check">
                <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                <label class="form-check-label" for="terms">
                    {!! __('J\'accepte les :terms_of_service et la :privacy_policy', [
                    'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="text-decoration-none" style="color: var(--um6p-red);">'.__('Conditions d\'utilisation').'</a>',
                    'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="text-decoration-none" style="color: var(--um6p-red);">'.__('Politique de confidentialité').'</a>',
                    ]) !!}
                </label>
            </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mt-1">
                <a class="login-link" href="{{ route('login') }}">
                    Déjà inscrit?
                </a>

                <button type="submit" class="btn btn-primary">
                    Créer
                </button>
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
