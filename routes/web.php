<?php

use Illuminate\Http\Request;

use App\Http\Controllers\SidebarController;
use App\Http\Controllers\WelcomeController;

use App\Http\Controllers\Administrateur\AdminController;
use App\Http\Controllers\Administrateur\DashboardController;
use App\Http\Controllers\Administrateur\AgentController;
use App\Http\Controllers\Administrateur\DepartementController;
use App\Http\Controllers\Administrateur\PrioriteController;
use App\Http\Controllers\Administrateur\HistoriqueAController;
use App\Http\Controllers\Administrateur\RechercheController;
use App\Http\Controllers\Administrateur\StatusController;
use App\Http\Controllers\Administrateur\technicienController;
use App\Http\Controllers\Administrateur\TicketController;
use App\Http\Controllers\Administrateur\DeclarationMaterielController;
use App\Http\Controllers\Agent\HistoriqueController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Agent\AcceuilController;
use App\Http\Controllers\Technicien\MaterielDeclarationController;
use App\http\Controllers\TicketChatController;



use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\Agent\TicketAController;
use App\Http\Controllers\Agent\AgentNotificationController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::get('/', [WelcomeController::class, 'index']);
require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
});

// Routes de recherche
Route::get('/recherche', [App\Http\Controllers\Administrateur\RechercheController::class, 'index'])->name('recherche')->middleware('auth');


// Routes d'authentification
require __DIR__.'/auth.php';

// Dashboard principal
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');


    Route::get('/settings', function () {
        return view('admin.settings');
    })->name('admin.settings');

    Route::get('/admin/tickets/index', [App\Http\Controllers\Administrateur\TicketController::class, 'recherche'])->name('admin.tickets.index');
    Route::get('/admin/historique/index', [App\Http\Controllers\Administrateur\HistoriqueAController::class, 'recherche'])->name('admin.historique.index');
    Route::get('/admin/declarationmateriel/index', [App\Http\Controllers\Administrateur\DeclarationMaterielController::class, 'recherche'])->name('admin.declarationmateriel.index');


    // Module: Admin
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.admin');
    Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.admin.create');
    Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.admin.store');
    Route::get('/admin/{id}/edit', [AdminController::class, 'edit'])->name('admin.admin.edit');
    Route::put('/admin/{id}', [AdminController::class, 'update'])->name('admin.admin.update');
    Route::delete('/admin/{id}', [AdminController::class, 'destroy'])->name('admin.admin.destroy');


    // Pour supprimer plusieurs administrateurs en une seule requête
    Route::delete('/admin/mass-destroy', [App\Http\Controllers\Administrateur\AdminController::class, 'massDestroy'])->name('admin.admin.mass_destroy');


    // AGENT
    Route::get('/agent', [AgentController::class, 'index'])->name('admin.agent');
    Route::get('/agent/create', [AgentController::class, 'create'])->name('admin.agent.create');
    Route::post('/agent/store', [AgentController::class, 'store'])->name('admin.agent.store');
    Route::get('/agent/{id}/edit', [AgentController::class, 'edit'])->name('admin.agent.edit');
    Route::put('/agent/{id}', [AgentController::class, 'update'])->name('admin.agent.update');
    Route::delete('/agent/{id}', [AgentController::class, 'destroy'])->name('admin.agent.destroy');


    // TECHNICIEN
    Route::get('/technicien', [TechnicienController::class, 'index'])->name('admin.technicien');
    Route::get('/technicien/create', [TechnicienController::class, 'create'])->name('admin.technicien.create');
    Route::post('/technicien/store', [TechnicienController::class, 'store'])->name('admin.technicien.store');
    Route::get('/technicien/{id}/edit', [TechnicienController::class, 'edit'])->name('admin.technicien.edit');
    Route::put('/technicien/{id}', [TechnicienController::class, 'update'])->name('admin.technicien.update');
    Route::delete('/technicien/{id}', [TechnicienController::class, 'destroy'])->name('admin.technicien.destroy');



    // Liste des départements
    Route::get('/departement', [DepartementController::class, 'index'])->name('admin.departement');
    // Formulaire pour créer
    Route::get('/departement/create', [DepartementController::class, 'create'])->name('admin.departement.create');
    // Formulaire pour modifier
    Route::get('/departement/{id}/edit', [DepartementController::class, 'edit'])->name('admin.departement.edit');
    // Supprimer un département
    Route::delete('/departement/{id}', [DepartementController::class, 'destroy'])->name('admin.departement.destroy');
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('departement', DepartementController::class);
    });


    // Module: Priorite
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/priorite', [PrioriteController::class, 'index'])->name('priorite.index');
        Route::get('/priorite/create', [PrioriteController::class, 'create'])->name('priorite.create');
        Route::post('/priorite', [PrioriteController::class, 'store'])->name('priorite.store');
        Route::get('/priorite/{priorite}/edit', [PrioriteController::class, 'edit'])->name('priorite.edit');
        Route::put('/priorite/{priorite}', [PrioriteController::class, 'update'])->name('priorite.update');
        Route::delete('/priorite/{priorite}', [PrioriteController::class, 'destroy'])->name('priorite.destroy');
    });


    // Affichage de tous les statuts
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/status', [StatusController::class, 'index'])->name('status.index');
        Route::get('/status/create', [StatusController::class, 'create'])->name('status.create');
        Route::post('/status', [StatusController::class, 'store'])->name('status.store');
        Route::get('/status/{id}/edit', [StatusController::class, 'edit'])->name('status.edit');
        Route::put('/status/{id}', [StatusController::class, 'update'])->name('status.update');
        Route::delete('/status/{id}', [StatusController::class, 'destroy'])->name('status.destroy');
    });


    // Module: Hisorique
    Route::get('/admin/historique/index', [HistoriqueAController::class, 'historique'])->name('admin.historique.index');
    Route::get('/admin/historique/{id}', [HistoriqueAController::class, 'voir'])->name('admin.historique.voir');

    //declaration materiel
        Route::get('admin/declarationmateriel/index', [App\Http\Controllers\Administrateur\DeclarationMaterielController::class, 'index'])->name('admin.declarationmateriel.index');
        Route::put('/admin/declarationmateriel/{id}/status', [DeclarationMaterielController::class, 'updateStatus'])->name('admin.declarationmateriel.updateStatus');
        Route::put('/admin/declarationmateriel/{id}/update-status', [DeclarationMaterielController::class, 'updateStatus'])->name('admin.declarationmateriel.updateStatus');
        Route::get('/admin/declarationmateriel/{id}', [DeclarationMaterielController::class, 'show'])->name('admin.declarationmateriel.voir');
        Route::delete('admin/declarationmateriel/{id}', [DeclarationMaterielController::class, 'destroy'])->name('admin.declarationmateriel.destroy');
    });

    // Module: Tickets
    Route::get('/tickets', [TicketController::class, 'index'])->name('admin.tickets');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('admin.tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('admin.tickets.store');
    Route::get('/tickets/{id}/edit', [TicketController::class, 'edit'])->name('admin.tickets.edit');
    Route::get('/tickets/{id}/voir', [TicketController::class, 'voir'])->name('admin.tickets.voir');
    Route::put('/tickets/{id}', [TicketController::class, 'update'])->name('admin.tickets.update');
    Route::delete('/tickets/{id}', [TicketController::class, 'destroy'])->name('admin.tickets.destroy');
    Route::put('/tickets/{id}/update-priorite', [TicketController::class, 'updatePriorite'])->name('tickets.updatePriorite');
    Route::put('/tickets/{id}/update-technicien', [TicketController::class, 'updateTechnicien'])->name('tickets.updateTechnicien');



// Module: Notifications
    Route::get('/notifications', function () {
        return view('admin.notifications.index');
    })->name('admin.notifications');
    Route::get('/notifications/create', function () {
        return view('admin.notifications.create');
    })->name('admin.notifications.create');
    Route::get('/notifications/{id}/edit', function ($id) {
        return view('admin.notifications.edit', compact('id'));
    })->name('admin.notifications.edit');

    // Module: Rapports
    Route::get('/rapports', function () {
        return view('admin.rapports.index');
    })->name('admin.rapports');
    Route::get('/rapports/create', function () {
        return view('admin.rapports.create');
    })->name('admin.rapports.create');
    Route::get('/rapports/{id}/edit', function ($id) {
        return view('admin.rapports.edit', compact('id'));
    })->name('admin.rapports.edit');


Route::get('/tickets/{id}/voir/{notification_id}', [\App\Http\Controllers\Agent\NotificationController::class, 'voirTicket'])->name('voir.ticket');



// Technicien - Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/admin/technicien/dashboard', function () {
        return view('tehnicien.dashboard');
    })->name('admin.tehnicien.dashboard');

    Route::get('technicien/dashboard', [DashboardController::class, 'index'])->name('technicien.dashboard');

    Route::get('/technicien/tickets/tous', [App\Http\Controllers\Technicien\TicketController::class, 'tous'])->name('technicien.tickets.tous');
    Route::get('/technicien/tickets/urgents', [App\Http\Controllers\Technicien\TicketController::class, 'urgents'])->name('technicien.tickets.urgents');
    Route::get('/technicien/tickets/en-attente', [App\Http\Controllers\Technicien\TicketController::class, 'enAttente'])->name('technicien.tickets.enAttente');
    Route::get('/technicien/tickets/en-cours', [App\Http\Controllers\Technicien\TicketController::class, 'enCours'])->name('technicien.tickets.enCours');
    Route::get('/technicien/tickets/en-pause', [App\Http\Controllers\Technicien\TicketController::class, 'enPause'])->name('technicien.tickets.enPause');
    Route::get('/technicien/tickets/resolus', [App\Http\Controllers\Technicien\TicketController::class, 'resolus'])->name('technicien.tickets.resolus');
    Route::get('/technicien/tickets/rejetes', [App\Http\Controllers\Technicien\TicketController::class, 'rejetes'])->name('technicien.tickets.rejetes');

    Route::get('/technicien/tickets/filtre', [App\Http\Controllers\Technicien\TicketController::class, 'recherche'])->name('technicien.tickets.filtre');
    Route::get('/tickets/recherche', [App\Http\Controllers\Technicien\TicketController::class, 'recherche'])->name('tickets.recherche');
    Route::get('/materiel_declarations/recherche', [App\Http\Controllers\Technicien\MaterielDeclarationController::class, 'recherche'])->name('materiel_declarations.recherche');


    // Tickets
    Route::get('/tickets', function () {
        return view('technicien.tickets.index');
    })->name('technicien.tickets');

    // Tickets filtrés par statut
    Route::get('/tickets/mes-tickets', [App\Http\Controllers\Technicien\TicketController::class, 'tous'])->name('technicien.tickets.mes');
    Route::get('/tickets/en-attente', [\App\Http\Controllers\Technicien\TicketController::class, 'enAttente'])->name('technicien.tickets.attente');
    Route::get('/tickets/en-cours', [\App\Http\Controllers\Technicien\TicketController::class, 'enCours'])->name('technicien.tickets.cours');
    Route::get('/tickets/en-pause', [\App\Http\Controllers\Technicien\TicketController::class, 'enPause'])->name('technicien.tickets.pause');
    Route::get('/tickets/resolus', [\App\Http\Controllers\Technicien\TicketController::class, 'resolus'])->name('technicien.tickets.resolus');
    Route::get('/tickets/urgents', [\App\Http\Controllers\Technicien\TicketController::class, 'urgents'])->name('technicien.tickets.urgents');
    Route::get('/technicien/tickets/{id}', [App\Http\Controllers\Technicien\TicketController::class, 'show'])->name('technicien.tickets.show');
    Route::get('/tickets/aujourdhui', [App\Http\Controllers\Technicien\TicketController::class, 'aujourdHui'])->name('technicien.tickets.aujourdhui');
    Route::put('/technicien/tickets/{ticket}/status', [\App\Http\Controllers\Technicien\TicketController::class, 'updateStatus'])->name('technicien.tickets.updateStatus');
    Route::get('technicien/materiel_declarations/index', [\App\Http\Controllers\Technicien\MaterielDeclarationController::class, 'index'])->name('technicien.materiel_declarations.index');
    Route::get('technicien/materiel_declarations/create', [\App\Http\Controllers\Technicien\MaterielDeclarationController::class, 'create'])->name('technicien.materiel_declarations.create');
    Route::get('technicien/materiel_declarations/store', [\App\Http\Controllers\Technicien\MaterielDeclarationController::class, 'store'])->name('technicien.materiel_declarations.store');
    Route::post('technicien/materiel_declarations/store', [\App\Http\Controllers\Technicien\MaterielDeclarationController::class, 'store'])->name('technicien.materiel_declarations.store');
    Route::get('technicien/materiel_declarations/{id}/edit', [\App\Http\Controllers\Technicien\MaterielDeclarationController::class, 'edit'])->name('technicien.materiel_declarations.edit');
    Route::delete('technicien/materiel_declarations/{id}', [\App\Http\Controllers\Technicien\MaterielDeclarationController::class, 'destroy'])->name('technicien.materiel_declarations.destroy');
    Route::put('technicien/materiel_declarations/{id}', [MaterielDeclarationController::class, 'update'])->name('technicien.materiel_declarations.update');
    Route::get('/technicien/materiel_declarations/{id}', [MaterielDeclarationController::class, 'show'])->name('technicien.materiel_declarations.show');
    Route::get('/technicien/historique/{id}/voir', [\App\Http\Controllers\Technicien\TicketController::class, 'showHistorique'])->name('technicien.historique.voir');
    Route::get('/technicien/historique', [App\Http\Controllers\Technicien\TicketController::class, 'historique'])->name('technicien.historique.show');
    Route::put('/technicien/tickets/{id}/status', [TicketController::class, 'updateStatus'])->name('technicien.tickets.updateStatus');
    Route::get('/tickets/aujourdhui', [App\Http\Controllers\Technicien\TicketController::class, 'aujourdhui'])->name('technicien.tickets.aujourdhui');

    Route::get('/technicien/tickets/filtre', [App\Http\Controllers\Technicien\TicketController::class,'recherche'])->name('technicien.tickets.filtre');
    Route::get('admin/tickets', [TicketController::class, 'index'])->name('admin.tickets.index');



    Route::get('/tickets/create', function () {
        return view('technicien.tickets.create');
    })->name('technicien.tickets.create');
    Route::get('/tickets/{id}/edit', function ($id) {
        return view('technicien.tickets.edit', compact('id'));
    })->name('technicien.tickets.edit');

    // Nouveaux tickets
    Route::get('/nvtickets', function () {
        return view('technicien.nvtickets.create');
    })->name('technicien.nvtickets.create');

    // Tickets résolus
    Route::get('/resolus', function () {
        return view('technicien.resolus.index');
    })->name('technicien.resolus');
    Route::get('/resolus/{id}/edit', function ($id) {
        return view('technicien.resolus.edit', compact('id'));
    })->name('technicien.resolus.edit');

});


    // Routes pour les tickets (Agent)
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/agent/acceuil', [App\Http\Controllers\Agent\AcceuilController::class, 'index'])->name('agent.acceuil');
     });

        // Agents- Routes
        Route::prefix('agent')->group(function () {
        // Afficher le formulaire de création et enregistrer ticket
        Route::get('agent/nvtickets/create', [App\Http\Controllers\Agent\TicketAController::class, 'create'])->name('agent.nvtickets.create');
        Route::post('agent/nvtickets/store', [App\Http\Controllers\Agent\TicketAController::class, 'store'])->name('agent.nvtickets.store');


        // Affiche tous les tickets créés par l'agent connecté
            Route::get('/agent/tickets', [TicketAController::class, 'index'])->name('agent.tickets.index');


            Route::get('/agent/mestickets/filtrer', [App\Http\Controllers\Agent\TicketAController::class, 'filteredTickets'])->name('agent.mestickets.filtered');
            Route::get('agent/mestickets/index', [App\Http\Controllers\Agent\TicketAController::class, 'showTickets'])->name('agent.mestickets.index');
            Route::get('agent/mestickets/create', [App\Http\Controllers\Agent\TicketAController::class, 'create'])->name('agent.mestickets.create');
            Route::get('agent/mestickets/{id}/edit', [App\Http\Controllers\Agent\TicketAController::class, 'edit'])->name('agent.mestickets.edit');
            Route::put('agent/mestickets/{id}', [App\Http\Controllers\Agent\TicketAController::class, 'update'])->name('agent.mestickets.update');
            Route::get('agent/mestickets/{id}/show', [App\Http\Controllers\Agent\TicketAController::class, 'show'])->name('agent.mestickets.show');

    Route::get('/agent/mestickets', [TicketAController::class, 'showTickets'])->name('agent.mestickets.index');
    Route::get('/agent/mestickets/{id}', [TicketAController::class, 'show'])->name('agent.mestickets.show'); // Détails des tickets en cours
    Route::get('/agent/historique', [TicketAController::class, 'historique'])->name('agent.historique.index');
    Route::get('/agent/historique/{id}', [TicketAController::class, 'showHistorique'])->name('agent.historique.showHistorique'); // Détails des tickets dans l'historique

            Route::get('/agent/mestickets', [TicketAController::class, 'index'])->name('agent.mestickets.index');


            // Notifications
        Route::middleware(['auth'])->group(function () {
            Route::get('/notifications', [AgentNotificationController::class, 'index'])->name('agent.notifications.index');
            Route::get('/notifications/{id}', [AgentNotificationController::class, 'show'])->name('agent.notifications.show');
        });

});


Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});


/* Profil et paramètres
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', function () {
        return view('profile.edit');
    })->name('profile.edit');

    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');
});*/

// Toggle thème clair/sombre
Route::post('/theme/toggle', function (Request $request) {
    $darkMode = $request->input('dark_mode', false);
    Session::put('dark_mode', $darkMode);
    return response()->json(['success' => true]);
})->middleware(['auth'])->name('theme.toggle');
// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->middleware(['auth'])->name('logout');


Route::get('/sidebar/toggle', [SidebarController::class, 'toggle'])->name('sidebar.toggle');
