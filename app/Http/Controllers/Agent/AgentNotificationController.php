<?php

namespace App\Http\Controllers\Agent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AgentNotificationController
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->orderBy('created_at', 'desc')->get();

        return view('agent.notifications.index', compact('notifications'));
    }

    public function show($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);

        // Marquer la notification comme lue si elle ne l'est pas déjà
        if ($notification->unread()) {
            $notification->markAsRead();
        }

        return view('agent.notifications.show', compact('notification'));
    }



}
