<!DOCTYPE html>
<html>
<head>
    <title>Ticket Résolu</title>
</head>
<body>
<h2>Bonjour {{ $ticket->agent->name }},</h2>
<p>Votre ticket #{{ $ticket->id }} a été <strong>résolu</strong>.</p>
<p>Description : {{ $ticket->description }}</p>
</body>
</html>
