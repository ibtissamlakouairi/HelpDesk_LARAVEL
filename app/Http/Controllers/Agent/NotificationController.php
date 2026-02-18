<?php

namespace App\Http\Controllers\Agent;

class NotificationController
{

    public function notification()
    {
        $notifications = auth()->user()->unreadNotifications;
        return view('agent.notification', compact('notifications'));
    }

    public function voirTicket($id, $notification_id)
    {
        $notification = auth()->user()->notifications()->find($notification_id);
        if ($notification) {
            $notification->markAsRead();
        }

        return redirect("/tickets/{$id}");
    }

}
