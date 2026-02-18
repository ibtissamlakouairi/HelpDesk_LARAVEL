<h2>Notifications</h2>
<ul>
    @foreach($notifications as $notification)
    <li>
        {{ $notification->data['message'] }}
        <a href="{{ route('voir.ticket', [
            'id' => $notification->data['ticket_id'],
            'notification_id' => $notification->id
        ]) }}">Voir le ticket</a>
    </li>
    @endforeach

</ul>
