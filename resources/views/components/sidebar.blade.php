@php
// Déterminer le rôle de l'utilisateur connecté
$userRole = Auth::user()->role ?? 'agent'; // Valeur par défaut
$avatarUrl = Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name ?? 'User').'&color=FFFFFF&background=9D0208';
@endphp

<div class="sidebar {{ $userRole }}-sidebar">
    <div class="sidebar-header">
        <div class="logo-container">
            <img src="{{ asset('images/um6p_wordmark_(2024).svg') }}" alt="UM6P Logo" height="40">
            <div class="logo-text">
                <h5>Plateforme Help Desk</h5>
                <p>
                    @if($userRole == 'admin')
                    Administrateur
                    @elseif($userRole == 'technicien')
                    Technicien
                    @else
                    Agent
                    @endif
                </p>
            </div>
        </div>
        <button class="btn btn-sm sidebar-toggle d-md-none">
            <i class="bi bi-chevron-left"></i>
        </button>
    </div>

   <!-- <form action="{{ route('recherche') }}" method="GET" class="search-box">
        <div class="input-group">
        <span class="input-group-text bg-transparent border-0">
            <i class="bi bi-search"></i>
        </span>
            <input type="text" name="query" class="form-control border-0 shadow-none" placeholder="Rechercher...">
        </div>
    </form> -->


    @if($userRole == 'admin')
    <!-- Menu Admin -->
    <ul class="sidebar-menu">
        <!-- Tableau de bord -->
        <li class="sidebar-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                <i class="bi bi-speedometer2"></i>
                <span>Tableau de bord</span>
            </a>
        </li>

        <!-- Utilisateurs -->
        <li class="sidebar-item 'active' : '' }}">
            <a href="#collapseUsers" class="sidebar-link" data-toggle="collapse" aria-expanded="{{ request()->is('admin/admin*') || request()->is('admin/agent*') || request()->is('admin/technicien*') ? 'true' : 'false' }}" aria-controls="collapseUsers">
                <i class="bi bi-people-fill"></i>
                <span>Utilisateurs</span>
                <i class="bi bi-chevron-down ml-auto arrow-icon"></i>
            </a>
            <div id="collapseUsers" class="collapse {{ request()->is('admin/admin*') || request()->is('admin/agent*') || request()->is('admin/technicien*') ? 'show' : '' }}">
                <ul class="sidebar-submenu">
                    <div class="sidebar-item {{ request()->is('admin/admin*') ? 'active' : '' }}">
                        <a href="{{ route('admin.admin') }}" class="sidebar-link">
                            <i class="bi bi-person-gear"></i>
                            <span>Administrateurs</span>
                        </a>
                    </div>
                    <div class="sidebar-item {{ request()->is('admin/agent*') ? 'active' : '' }}">
                        <a href="{{ route('admin.agent') }}" class="sidebar-link">
                            <i class="bi bi-person-vcard"></i>
                            <span>Agents</span>
                        </a>
                    </div>
                    <div class="sidebar-item {{ request()->is('admin/technicien*') ? 'active' : '' }}">
                        <a href="{{ route('admin.technicien') }}" class="sidebar-link">
                            <i class="bi bi-tools"></i>
                            <span>Techniciens</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Départements -->
        <li class="sidebar-item {{ request()->is('admin/pannecategories*') ? 'active' : '' }}">
            <a href="{{ route('admin.departement') }}" class="sidebar-link">
                <i class="bi bi-diagram-3-fill"></i>
                <span>Départements</span>
            </a>
        </li>

        <!-- Priorités -->
        <li class="sidebar-item {{ request()->is('admin/analytics/priorite*') ? 'active' : '' }}">
            <a href="{{ route('admin.priorite.index') }}" class="sidebar-link">
                <i class="bi bi-flag-fill"></i>
                <span>Priorités</span>
            </a>
        </li>

        <!-- Status -->
        <li class="sidebar-item {{ request()->is('admin/analytics/status*') ? 'active' : '' }}">
            <a href="{{ route('admin.status.index') }}" class="sidebar-link">
                <i class="bi bi-check2-square"></i>
                <span>Status</span>
            </a>
        </li>

        <!-- Aujourd'hui -->
        <li class="sidebar-item {{ request('filter') == 'today' ? 'active' : ''}}">
            <a href="{{ route('admin.tickets.index', ['filter' => 'today']) }}" class="sidebar-link">
                <i class="bi bi-calendar-day"></i>
                <span>Aujourd'hui</span>
            </a>
        </li>

        <!-- tickets -->
        <li class="sidebar-item {{ request()->is('admin/tickets*') ? 'show' : ''  }}">
            <a href="{{ route('admin.tickets.index') }}" class="sidebar-link">
                <i class="bi bi-ticket-detailed-fill"></i>
                <span>Tickets</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('admin/notifications*') ? 'active' : '' }}">
           <a href="{{ route('admin.historique.index') }}" class="sidebar-link">
               <i class="bi bi-clock-history"></i>
               <span>historique</span>
           </a>
        </li>

        <li class="sidebar-item {{ request()->is('admin/notifications*') ? 'active' : '' }}">
           <a href="{{ route('admin.declarationmateriel.index') }}" class="sidebar-link">
               <i class="bi bi-box-seam"></i>
              <span>Déclaration materiel</span>
           </a>
        </li>
    </ul>

    @elseif($userRole == 'technicien')
    <!-- Menu Technicien -->
    <ul class="sidebar-menu">
        <li class="sidebar-item {{ request()->is('technicien/dashboard') ? 'active' : '' }}">
            <a href="{{ route('technicien.dashboard') }}" class="sidebar-link">
                <i class="bi bi-house"></i>
                <span>Tableau de bord</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('technicien/maintenance*') ? 'active' : '' }}">
            <a href="{{ route('technicien.tickets.aujourdhui') }}" class="sidebar-link">
                <i class="bi bi-clock-fill"></i>
                <span>Aujourd'hui</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('technicien/maintenance*') ? 'active' : '' }}">
            <a href="{{ route('technicien.tickets.mes') }}" class="sidebar-link">
                <i class="bi bi-clock-fill"></i>
                <span>Tickets</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('tickets/completed') ? 'active' : '' }}">
            <a href="{{ route('technicien.materiel_declarations.index') }}" class="sidebar-link">
                <i class="bi bi-check-circle"></i>
                <span>Déclare un matériel</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('tickets/archived') ? 'active' : '' }}">
            <a href="{{ route('technicien.historique.show') }}" class="sidebar-link">
                <i class="bi bi-archive-fill"></i>
                <span>Historique</span>
            </a>
        </li>
    </ul>


    @else
    <!-- Menu Agent -->
    <ul class="sidebar-menu">
        <li class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <a href="{{ route('agent.acceuil') }}" class="sidebar-link">
                <i class="bi bi-house"></i>
                <span>Accueil</span>
            </a>
        </li>
        <li class="sidebar-item {{ request()->is('tickets*') ? 'active' : '' }}">
            <a href="{{ route('agent.nvtickets.create') }}" class="sidebar-link">
                <i class="bi bi-file-plus"></i>
                <span>Nouvelle ticket</span>
            </a>
        </li>
        <li class="sidebar-item {{ request()->is('agent/demandes*') ? 'active' : '' }}">
            <a href="{{ route('agent.mestickets.index') }}" class="sidebar-link">
                <i class="bi bi-ticket"></i>
                <span>Mes tickets</span>
            </a>
        </li>
      <!--  <li class="sidebar-item {{ request()->is('agent/notifications*') ? 'active' : '' }}">
            <a href="{{ route('agent.notifications.index') }}" class="sidebar-link">
                <i class="bi bi-bell"></i>
                <span>Notifications</span>
                <span class="badge bg-primary rounded-pill ms-auto">3</span>
            </a>
        </li> -->
        <li class="sidebar-item {{ request()->is('agent/historique*') ? 'active' : '' }}">
            <a href="{{ route('agent.historique.index') }}" class="sidebar-link">
                <i class="bi bi-clock"></i>
                <span>Historique</span>
                <span class="badge bg-primary rounded-pill ms-auto"></span>
            </a>
        </li>
    </ul>
    @endif

    <!-- Pied de la sidebar -->

    <div class="sidebar-footer">
        <ul class="sidebar-menu">

            <li class="sidebar-item {{ request()->is('profile/edit') ? 'active' : '' }}">
                <a href="{{ route('profile.show') }}" class="sidebar-link">
                    <i class="bi bi-person-circle"></i>
                    <span>Mon Profil</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('logout') }}" class="sidebar-link"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Déconnexion</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
            <li class="sidebar-item">
                <div class="sidebar-link">
                    <i class="bi bi-moon"></i>
                    <span>Mode sombre</span>
                    <div class="form-check form-switch ms-auto">
                        <input class="form-check-input" type="checkbox" id="darkModeSwitch"
                               {{ session('dark_mode', false) ? 'checked' : '' }}>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        const darkModeSwitch = document.getElementById('darkModeSwitch');

        darkModeSwitch.addEventListener('change', function() {
            const darkMode = this.checked ? 1 : 0;

            // Appliquer le mode sombre immédiatement
            if (darkMode) {
                document.body.classList.add('dark-mode');
            } else {
                document.body.classList.remove('dark-mode');
            }

            // Envoyer la requête AJAX à Laravel pour enregistrer la préférence
            fetch("{{ route('theme.toggle') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ dark_mode: darkMode })
            }).then(response => response.json())
                .then(data => console.log('Mode sombre mis à jour'))
                .catch(error => console.error('Erreur:', error));
        });
    });
</script>
