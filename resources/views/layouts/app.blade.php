<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#9D0208">

    <title>{{ config('app.name', 'Plateforme Help Desk') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />


    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery (nécessaire pour Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Styles -->
    @include('components.css')

    <!-- CSS Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- JS jQuery + Select2 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <!-- Page-specific CSS -->
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet">

    <style>

        :root {
            --primary-color: #9D0208;
            --primary-hover: #BD1F1F;
            --primary-active: #7A0206;
            --primary-subtle: rgba(157, 2, 8, 0.1);
            --secondary-color: #F9F9F9;
            --text-color: #333333;
            --text-muted: #6C757D;
            --border-color: #E9ECEF;
            --success-color: #00C853;
            --warning-color: #FFA000;
            --danger-color: #F44336;
            --info-color: #2196F3;
            --sidebar-width: 240px;
            --header-height: 64px;
            --card-border-radius: 12px;
            --sidebar-item-radius: 8px;
            --transition-speed: 0.3s;
        }

        /* Base Styles */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F5F7FB;
            color: var(--text-color);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            min-height: 100vh;
            transition: background-color var(--transition-speed) ease;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 6px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #D1D5DB;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #9CA3AF;
        }

        /* Layout */
        .layout-container {
            display: flex;
            min-height: 100vh;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: margin-left var(--transition-speed) ease;
            flex-direction: column;
            position: relative;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /* Top Navbar */
        .top-navbar {
            height: var(--header-height);
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            padding: 0 24px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: background-color var(--transition-speed) ease, border-color var(--transition-speed) ease;
        }

        .page-title h6 {
            font-weight: 600;
            font-size: 16px;
            color: var(--text-color);
            margin: 0;
            transition: color var(--transition-speed) ease;
        }

        /* Notification Button */
        .notification-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: transparent;
            border: none;
            color: var(--text-color);
            position: relative;
            padding: 0;
            transition: background-color var(--transition-speed) ease, color var(--transition-speed) ease;
        }

        .notification-btn:hover {
            background-color: var(--primary-subtle);
            color: var(--primary-color);
        }

        .notification-badge {
            position: absolute;
            top: 0;
            right: 0;
            transform: translate(25%, -25%);
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            transition: background-color var(--transition-speed) ease;
        }

        .notification-dropdown {
            width: 320px;
            padding: 0;
            border-radius: var(--card-border-radius);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            overflow: hidden;
            animation: dropdown-fade 0.2s ease;
            transform-origin: top right;
        }

        @keyframes dropdown-fade {
            from {
                opacity: 0;
                transform: scale(0.98) translateY(-10px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .notification-dropdown .dropdown-header {
            background-color: #F8F9FA;
            padding: 16px;
            font-weight: 600;
            border-bottom: 1px solid var(--border-color);
            transition: background-color var(--transition-speed) ease, border-color var(--transition-speed) ease;
        }

        .notification-item {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            transition: background-color var(--transition-speed) ease;
        }

        .notification-item:hover {
            background-color: var(--primary-subtle);
        }

        .notification-content {
            font-size: 14px;
        }

        .notification-time {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .view-all {
            padding: 12px;
            font-weight: 500;
            color: var(--primary-color);
            text-align: center;
            display: block;
            transition: background-color var(--transition-speed) ease;
        }

        .view-all:hover {
            background-color: var(--primary-subtle);
            color: var(--primary-color);
        }

        /* User Dropdown */
        .user-dropdown-toggle {
            background-color: transparent;
            border: none;
            padding: 6px 12px;
            border-radius: 30px;
            transition: background-color var(--transition-speed) ease;
        }

        .user-dropdown-toggle:hover {
            background-color: var(--primary-subtle);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: border-color var(--transition-speed) ease;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-name {
            font-size: 14px;
            font-weight: 500;
            margin: 0 8px;
            transition: color var(--transition-speed) ease;
        }

        .user-dropdown-menu {
            min-width: 220px;
            border-radius: var(--card-border-radius);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            overflow: hidden;
            padding: 8px 0;
            animation: dropdown-fade 0.2s ease;
            transform-origin: top right;
        }

        .user-dropdown-menu .dropdown-item {
            padding: 10px 16px;
            font-size: 14px;
            transition: background-color var(--transition-speed) ease, color var(--transition-speed) ease;
        }

        .user-dropdown-menu .dropdown-item:hover {
            background-color: var(--primary-subtle);
            color: gray;
        }

        .user-dropdown-menu .dropdown-item i {
            width: 20px;
            text-align: center;
            margin-right: 8px;
        }

        .user-dropdown-menu .dropdown-divider {
            margin: 8px 0;
        }

        .logout-item {
            color: var(--danger-color);
        }

        .logout-item:hover {
            background-color: rgba(244, 67, 54, 0.1) !important;
            color: var(--danger-color) !important;
        }

        /* Page Content */
        .page-content {
            flex: 1;
            padding: 24px;
            background-color: #F5F7FB;
            transition: background-color var(--transition-speed) ease;
        }

        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: indianred;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: opacity var(--transition-speed) ease, visibility var(--transition-speed) ease, background-color var(--transition-speed) ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            z-index: 999;
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background-color: var(--primary-hover);
        }

        .fixed-top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030; /* plus haut que le reste */
            background-color: #fff; /* ou la couleur de ton navbar */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Page loader */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: transparent;
            z-index: 9999;
            overflow: hidden;
        }

        .page-loader::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 0;
            background-color: indianred;
            animation: loading 1s infinite ease-in-out;
        }

        @keyframes loading {
            0% {
                width: 0;
                left: 0;
            }
            50% {
                width: 50%;
            }
            100% {
                width: 0;
                left: 100%;
            }
        }

        /* Dark Mode */
        body.dark-mode {
            background-color: #121212;
            color: #E0E0E0;
        }

        body.dark-mode ::-webkit-scrollbar-thumb {
            background: #4B5563;
        }

        body.dark-mode ::-webkit-scrollbar-thumb:hover {
            background: #6B7280;
        }

        body.dark-mode .top-navbar {
            background-color: #1E1E1E;
            border-color: #333333;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        body.dark-mode .page-title h6 {
            color: #E0E0E0;
        }

        body.dark-mode .notification-btn,
        body.dark-mode .user-dropdown-toggle {
            color: #E0E0E0;
        }

        body.dark-mode .notification-btn:hover,
        body.dark-mode .user-dropdown-toggle:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        body.dark-mode .notification-badge {
            border-color: #1E1E1E;
        }

        body.dark-mode .user-avatar {
            border-color: #1E1E1E;
        }

        body.dark-mode .notification-dropdown,
        body.dark-mode .user-dropdown-menu {
            background-color: #1E1E1E;
            border-color: #333333;
        }

        body.dark-mode .dropdown-item {
            color: #E0E0E0;
        }

        body.dark-mode .dropdown-item:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        body.dark-mode .dropdown-header {
            background-color: #2A2A2A;
            color: #E0E0E0;
            border-color: #333333;
        }

        body.dark-mode .dropdown-divider {
            border-color: #333333;
        }

        body.dark-mode .notification-item {
            border-color: #333333;
        }

        body.dark-mode .notification-time {
            color: #AAAAAA;
        }

        body.dark-mode .page-content {
            background-color: #121212;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
            }

            .page-content {
                padding: 16px;
            }

            .top-navbar {
                padding: 0 16px;
            }
        }

        @media (max-width: 576px) {
            .notification-dropdown {
                width: 280px;
            }

            .user-dropdown-menu {
                min-width: 200px;
            }
        }
    </style>

    @stack('styles')

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="{{ session('dark_mode', false) ? 'dark-mode' : '' }}">
<!-- Page Loader -->
<div class="page-loader" id="pageLoader"></div>
<div class="layout-container">
    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content -->
    <main class="main-content {{ Session::get('sidebar_collapsed', false) ? 'expanded' : '' }} mt-0 pt-0" id="mainContent">
        <header class="top-navbar sticky-top bg-white shadow-sm">
            <div class="d-flex justify-content-between align-items-center w-100">
                <div class="page-title">
                    <h6>@yield('page-title', 'UM6P Help Desk - suivie & maintenance')</h6>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Notifications Dropdown -->
                    <div class="dropdown">
                        <button class="btn notification-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                            <i class="bi bi-bell"></i>
                            @if(Auth::user() && Auth::user()->unreadNotifications->count() > 0)
                            <span class="notification-badge">
                                    {{ Auth::user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                            <div class="dropdown-header d-flex justify-content-between align-items-center">
                                <span>Notifications</span>
                                @if(Auth::user() && Auth::user()->unreadNotifications->count() > 0)
                                <a href="#" class="text-decoration-none small text-primary">Marquer comme lu</a>
                                @endif
                            </div>

                            @if(Auth::user() && Auth::user()->notifications->count() > 0)
                            <div class="notifications-list" style="max-height: 350px; overflow-y: auto;">
                                @foreach(Auth::user()->notifications->take(5) as $notification)
                                <a class="dropdown-item notification-item" href="#">
                                    <div class="d-flex align-items-start">
                                        <div class="notification-icon me-3">
                                            <div class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="bi bi-bell text-primary"></i>
                                            </div>
                                        </div>
                                        <div class="notification-content flex-grow-1">
                                            <div>{{ $notification->data['message'] }}</div>
                                            <div class="notification-time">{{ $notification->created_at->diffForHumans() }}</div>
                                        </div>
                                        @if($notification->unread())
                                        <div class="ms-2">
                                            <div class="unread-indicator bg-primary rounded-circle" style="width: 8px; height: 8px;"></div>
                                        </div>
                                        @endif
                                    </div>
                                </a>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-4">
                                <div class="mb-3">
                                    <i class="bi bi-bell-slash text-muted" style="font-size: 2rem;"></i>
                                </div>
                                <p class="text-muted mb-0">Aucune notification</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="dropdown">
                        <button class="btn user-dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar">
                                    <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name ?? 'User').'&color=FFFFFF&background=9D0208' }}"
                                         alt="Avatar">
                                </div>
                                <span class="user-name d-none d-md-inline">{{ Auth::user()->name ?? 'Utilisateur' }}</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">
                            <li>
                                <div class="dropdown-item-text px-3 py-2">
                                    <div class="fw-medium">{{ Auth::user()->name ?? 'Utilisateur' }}</div>
                                    <div class="small text-muted">{{ Auth::user()->email ?? '' }}</div>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person"></i> Mon profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item logout-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="page-content">
            @yield('content')
        </div>

        <!-- Back to top button -->
        <button class="back-to-top" id="backToTop">
            <i class="bi bi-arrow-up"></i>
        </button>
    </main>
</div>

<!-- Core JavaScript -->
<script src="{{ asset('js/layout.js') }}" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

@stack('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser les tooltips Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Ajouter une classe active au lien de menu correspondant à la page actuelle
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar-link').forEach(link => {
            const href = link.getAttribute('href');
            if (href && currentPath.includes(href.replace(/^https?:\/\/[^\/]+/, ''))) {
                link.closest('.sidebar-item').classList.add('active');

                // Si le lien est dans un sous-menu, ouvrir le sous-menu parent
                const parentSubmenu = link.closest('.submenu');
                if (parentSubmenu) {
                    parentSubmenu.closest('.sidebar-item.has-sub').classList.add('active');
                }
            }
        });

        // Gestion du bouton "Retour en haut"
        const backToTopButton = document.getElementById('backToTop');

        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('visible');
            } else {
                backToTopButton.classList.remove('visible');
            }
        });

        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Simuler un chargement de page
        const pageLoader = document.getElementById('pageLoader');
        pageLoader.style.display = 'block';

        window.addEventListener('load', function() {
            setTimeout(function() {
                pageLoader.style.display = 'none';
            }, 500);
        });

        // Ajouter le loader lors des clics sur les liens
        document.addEventListener('click', function(e) {
            const target = e.target.closest('a');
            if (target && target.href && !target.href.includes('#') && !target.href.includes('javascript:') && !e.ctrlKey && !e.metaKey) {
                pageLoader.style.display = 'block';
            }
        });

        // Ajouter le loader lors des soumissions de formulaire
        document.addEventListener('submit', function() {
            pageLoader.style.display = 'block';
        });
    });

    function generatePDF() {
        let original = document.getElementById('pdf-section');
        let clone = original.cloneNode(true);

        // --- AJOUTER L'EN-TÊTE ---
        let header = document.createElement('div');
        header.style.display = 'flex';
        header.style.alignItems = 'center';
        header.style.gap = '20px';
        header.style.marginBottom = '15px';
        header.style.borderBottom = '2px solid #ccc';
        header.style.paddingBottom = '10px';
        header.style.fontFamily = 'Arial, sans-serif';

        let logo = document.createElement('img');
        logo.src = 'images/um6p_wordmark_(2024).svg';
        logo.style.height = '80px';
        logo.style.objectFit = 'contain';

        let info = document.createElement('div');
        info.innerHTML = `
        <h2 style="margin: 0; font-size: 25px;"><b>Université Mohammed VI Polytechnique (UM6P)</b></h2>
        <p style="margin: 1px 0;">Service : Help Desk / Support Informatique</p>
        <p style="margin: 1px 0;">📍 Benguerir, Maroc | ✉️ helpdesk@um6p.ma | 📞 +212 5 24 43 33 33</p>
        <p style="margin: 1px 0;">📅 Date d’exportation : ${new Date().toLocaleDateString()}</p>
    `;

        header.appendChild(logo);
        header.appendChild(info);
        clone.insertBefore(header, clone.firstChild);

       // Ajouter un espace après l'en-tête
        let space = document.createElement('div');
        space.style.height = '40px';
        clone.insertBefore(space, header.nextSibling);

        // --- REMPLACER LES <select> PAR DU TEXTE ---
        clone.querySelectorAll('select').forEach(select => {
            let text = select.options[select.selectedIndex]?.text || 'Non défini';
            let span = document.createElement('span');
            span.textContent = text;
            span.style.fontWeight = 'bold';
            span.style.padding = '4px 8px';
            span.style.border = '1px solid #ccc';
            span.style.borderRadius = '4px';
            span.style.display = 'inline-block';
            select.parentNode.replaceChild(span, select);
        });

        // --- MASQUER LA COLONNE "Actions" ---
        let headerCells = clone.querySelectorAll('thead th');
        let actionsIndex = -1;
        headerCells.forEach((th, index) => {
            if (th.textContent.trim().toLowerCase() === 'actions') {
                actionsIndex = index;
            }
        });

        if (actionsIndex >= 0) {
            clone.querySelectorAll(`thead th:nth-child(${actionsIndex + 1})`).forEach(cell => {
                cell.style.display = 'none';
            });
            clone.querySelectorAll(`tbody td:nth-child(${actionsIndex + 1})`).forEach(cell => {
                cell.style.display = 'none';
            });
        }

        // --- RENDRE LA TABLE COMPLÈTE ---
        let tableContainer = clone.querySelector('.table-responsive');
        if (tableContainer) {
            tableContainer.style.maxHeight = 'none';
            tableContainer.style.overflow = 'visible';
        }

        // --- STYLES GLOBAUX POUR PDF ---
        let style = document.createElement('style');
        style.textContent = `
        #pdf-section {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        table {
            page-break-inside: auto;
            border-collapse: collapse;
            width: 100%;
        }
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        thead {
            display: table-header-group;
            background-color: #f2f2f2;
        }
        tfoot {
            display: table-footer-group;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
            font-size: 12px;
        }
        h1, h2, p {
            margin: 0;
        }
    `;
        clone.prepend(style);

        // --- GÉNÉRER LE PDF ---
        html2pdf().set({
            margin: 0.3,
            filename: 'tickets_um6p.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, useCORS: true },
            jsPDF: { unit: 'in', format: 'a4', orientation: 'landscape' },
            pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
        }).from(clone).save();
    }



    function exportToExcel() {
        const table = document.getElementById("Excel-file");
        const clonedTable = table.cloneNode(true);

        // Supprimer la colonne "Actions"
        for (let row of clonedTable.rows) {
            row.deleteCell(-1);
        }

        // Nettoyer les cellules : récupérer texte des <select>, <span>, <img>, etc.
        for (let row of clonedTable.rows) {
            for (let cell of row.cells) {
                // <select>
                const select = cell.querySelector("select");
                if (select) {
                    cell.innerText = select.options[select.selectedIndex].text;
                }

                // <span>
                const span = cell.querySelector("span");
                if (span) {
                    cell.innerText = span.textContent.trim();
                }

                // <img>
                const img = cell.querySelector("img");
                if (img) {
                    // Affiche soit le alt, soit un mot-clé générique
                    cell.innerText = img.alt ? img.alt : "Fichier joint";
                }
            }
        }

        // Export
        const wb = XLSX.utils.table_to_book(clonedTable, { sheet: "Tickets" });
        XLSX.writeFile(wb, "HelpDesk_Service.xlsx");
    }

</script>
</body>
</html>
