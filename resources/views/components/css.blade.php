<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --primary-color: #6C5CE7;
        --primary-light: #8A7EEF;
        --secondary-color: #F9F9F9;
        --text-color: #333333;
        --text-muted: #6C757D;
        --border-color: #E9ECEF;
        --success-color: #00C853;
        --warning-color: #FFA000;
        --danger-color: #F44336;
        --info-color: #2196F3;
        --sidebar-width: 240px;
        --header-height: 60px;
        --card-border-radius: 10px;
        --sidebar-item-radius: 8px;--primary: #b01116;
        --primary-dark: #8a0e12;
        --secondary: #f8f9fa;
        --text-dark: #333;
        --status-waiting: #ffc107;
        --status-in-progress: #0d6efd;
        --status-paused: #17a2b8;
        --status-resolved: #28a745;
        --status-rejected: #dc3545;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #F5F7FB;
        color: var(--text-color);
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    /* Layout */
    .layout-container {
        display: flex;
        min-height: 100vh;
    }

    /* Header */
    .main-header {
        height: var(--header-height);
        background-color: #FFFFFF;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        position: fixed;
        top: 0;
        right: 0;
        left: var(--sidebar-width);
        z-index: 1000;
        transition: left 0.3s ease;
    }

    .header-title {
        font-weight: 600;
        font-size: 18px;
        color: var(--text-color);
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .notification-bell {
        position: relative;
        cursor: pointer;
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: var(--danger-color);
        color: white;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .theme-toggle {
        cursor: pointer;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background-color 0.2s;
    }

    .theme-toggle:hover {
        background-color: #F0F0F0;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        overflow: hidden;
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-name {
        font-size: 14px;
        font-weight: 500;
    }

    /* Sidebar */
    .sidebar {
        width: var(--sidebar-width);
        background-color: #FFFFFF;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        border-right: 1px solid var(--border-color);
        display: flex;
        flex-direction: column;
        z-index: 1010;
        transition: all 0.3s ease;
        overflow-y: auto;
    }

    .sidebar-header {
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--border-color);
    }

    .logo-container {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .logo {
        width: 32px;
        height: 32px;
        background-color: var(--primary-color);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .logo-text h5 {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
    }

    .logo-text p {
        font-size: 12px;
        color: var(--text-muted);
        margin: 0;
    }

    .search-box {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-color);
    }

    .search-box .input-group {
        background-color: #F5F7FB;
        border-radius: 8px;
    }

    .search-box .input-group-text {
        color: var(--text-muted);
    }

    .search-box .form-control {
        background-color: transparent;
        font-size: 14px;
    }

    .search-box .form-control::placeholder {
        color: var(--text-muted);
    }

    .sidebar-content {
        flex: 1;
        padding: 15px 0;
        overflow-y: auto;
    }

    .sidebar-menu {
        list-style: none;
        padding: 0 15px;
        margin: 0;
    }

    .sidebar-item {
        margin: 5px 0;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        color: var(--text-color);
        text-decoration: none;
        transition: all 0.2s ease;
        border-radius: var(--sidebar-item-radius);
        font-size: 14px;
    }

    .sidebar-link:hover {
        background-color: #F6F7FB;
        color: #9D0208;
    }

    .sidebar-link i {
        font-size: 18px;
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }

    .sidebar-item.active .sidebar-link {
        background-color: #9D0208;
        color: white;
    }

    .sidebar-divider {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 20px 5px;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
    }

    .btn-add-category {
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        padding: 0;
        font-size: 14px;
    }

    .btn-add-category:hover {
        color: var(--primary-color);
    }

    .category-icon {
        font-size: 16px;
    }

    .category-icon.work {
        color: var(--primary-color);
    }

    .category-icon.personal {
        color: var(--info-color);
    }

    .category-icon.study {
        color: var(--warning-color);
    }

    .sidebar-footer {
        padding: 15px 0;
        border-top: 1px solid var(--border-color);
    }

    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    /* Main Content */
    .main-content {
        flex: 1;
        margin-left: var(--sidebar-width);
        padding: 80px 20px 20px;
        transition: margin-left 0.3s ease;
    }

    /* Dashboard Cards */
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .dashboard-card {
        background-color: #FFFFFF;
        border-radius: var(--card-border-radius);
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .card-title {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-muted);
        margin: 0;
    }

    .card-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .card-icon.purple {
        background-color: var(--primary-light);
    }

    .card-icon.green {
        background-color: var(--success-color);
    }

    .card-icon.orange {
        background-color: var(--warning-color);
    }

    .card-icon.red {
        background-color: var(--danger-color);
    }

    .card-value {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
    }

    .card-subtitle {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 5px;
    }

    /* Charts */
    .dashboard-charts {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .chart-container {
        background-color: #FFFFFF;
        border-radius: var(--card-border-radius);
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .chart-header {
        margin-bottom: 15px;
    }

    .chart-title {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }

    .chart-subtitle {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 5px;
    }

    /* Dark Mode */
    body.dark-mode {
        background-color: #121212;
        color: #E0E0E0;
    }

    body.dark-mode .sidebar,
    body.dark-mode .main-header,
    body.dark-mode .dashboard-card,
    body.dark-mode .chart-container {
        background-color: #1E1E1E;
        border-color: #333333;
    }

    body.dark-mode .sidebar-link {
        color: #E0E0E0;
    }

    body.dark-mode .sidebar-link:hover {
        background-color: #2A2A2A;
    }

    body.dark-mode .sidebar-item.active .sidebar-link {
        background-color: var(--primary-color);
        color: white;
    }

    body.dark-mode .search-box .input-group {
        background-color: #2A2A2A;
    }

    body.dark-mode .theme-toggle:hover {
        background-color: #2A2A2A;
    }

    body.dark-mode .header-title,
    body.dark-mode .logo-text h5,
    body.dark-mode .card-title,
    body.dark-mode .chart-title {
        color: #E0E0E0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .main-header {
            left: 0;
        }

        .main-content {
            margin-left: 0;
        }
    }

    /* Mode sombre */
    .dark-mode {
        background-color: #121212;
        color: #ffffff;
    }

    .dark-mode .sidebar {
        background-color: #1e1e1e;
    }

    .dark-mode .sidebar-link {
        color: #ffffff;
    }

    /* Sidebar */
    .sidebar-link {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        color: var(--text-color);
        text-decoration: none;
        transition: all 0.2s ease;
        border-radius: var(--sidebar-item-radius);
        font-size: 14px;
    }

    .sidebar-link:hover {
        background-color: transparent; /* Ne change pas de couleur au survol */
        color: var(--text-color); /* Garde la couleur d'origine lors du survol */
    }

    .sidebar-item.active .sidebar-link {
        background-color: #9D0208; /* Couleur d'élément actif, change seulement lors du clic */
        color: white;
    }
    .status-select {
        transition: all 0.3s ease;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.5rem center;
        background-size: 1em;
    }

    .status-select:hover {
        filter: brightness(95%);
    }

    .status-select:focus {
        outline: none;
        ring: 2px;
        ring-color: currentColor;
    }

    .sidebar-link .mr-2 {
        margin-right: 90px; /* Ajuste la valeur selon tes besoins */
    }
    /* Filtres de statut */
    .status-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
        padding: 15px;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .status-filters .btn {
        border-radius: 4px;
        font-size: 0.9rem;
        font-weight: 500;
        padding: 6px 12px;
        transition: all 0.2s;
    }

    .status-filters .btn-outline-warning.active {
        background-color: var(--status-waiting);
        border-color: var(--status-waiting);
        color: #212529;
    }

    .status-filters .btn-outline-primary.active {
        background-color: var(--status-in-progress);
        border-color: var(--status-in-progress);
        color: white;
    }

    .status-filters .btn-outline-info.active {
        background-color: var(--status-paused);
        border-color: var(--status-paused);
        color: white;
    }

    .status-filters .btn-outline-success.active {
        background-color: var(--status-resolved);
        border-color: var(--status-resolved);
        color: white;
    }

    .status-filters .btn-outline-danger.active {
        background-color: var(--status-rejected);
        border-color: var(--status-rejected);
        color: white;
    }

    /* Tableau des tickets */
    .tickets-card {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .tickets-table {
        width: 100%;
        margin-bottom: 0;
    }

    .tickets-table th {
        background-color: #f8f9fa;
        color: var(--text-dark);
        font-weight: 600;
        padding: 12px 15px;
        border-bottom: 2px solid var(--border-color);
    }

    .tickets-table td {
        padding: 12px 15px;
        vertical-align: middle;
        border-bottom: 1px solid var(--border-color);
    }

    .tickets-table tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }

    /* Badges de statut */
    .badge {
        font-weight: 500;
        padding: 5px 8px;
        border-radius: 4px;
    }

    /* Boutons d'action */
    .btn-action {
        padding: 4px 10px;
        font-size: 0.85rem;
        border-radius: 4px;
    }

    .btn-view {
        color: var(--primary);
        border-color: var(--primary);
        background-color: transparent;
    }

    .btn-view:hover {
        background-color: var(--primary);
        color: white;
    }

    /* Message vide */
    .empty-message {
        text-align: center;
        padding: 30px;
        color: var(--text-muted);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .tickets-table {
            display: block;
            overflow-x: auto;
        }

        .status-filters {
            padding: 10px;
        }

        .status-filters .btn {
            font-size: 0.8rem;
            padding: 5px 10px;
        }
    }


</style>
