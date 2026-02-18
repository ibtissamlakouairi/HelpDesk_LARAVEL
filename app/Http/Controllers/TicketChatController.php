<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketChat;
use App\Events\TicketMessageSent;


class TicketChatController extends Controller
{

    public function store(Request $request)
    {
        if (!$request->isMethod('post')) {
            abort(405, 'Méthode non autorisée');
        }

        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'message' => 'required|string',
        ]);

        $chat = TicketChat::create([
            'ticket_id' => $request->ticket_id,
            'sender_id' => auth()->id(),
            'message' => $request->message,
        ]);

        broadcast(new TicketMessageSent($chat))->toOthers();

        return response()->json(['status' => 'Message envoyé']);
    }

}
