<!DOCTYPE html>
<html>
<head>
<title>My Ticket</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f2f2f2;
}

.navbar{
    background:#1d22b5;
    color:white;
    padding:20px;
    font-size:24px;
    font-weight:bold;
}

.container{
    padding:30px;
}

.card{
    background:white;
    padding:20px;
    border-radius:20px;
    margin-bottom:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.status{
    color:green;
    font-weight:bold;
}

.btn{
    display:inline-block;
    margin-top:15px;
    background:#f4d742;
    padding:10px 20px;
    border-radius:15px;
    text-decoration:none;
    color:black;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="navbar">
    Tiket Saya
</div>

<div class="container">

    @foreach($tickets as $ticket)

    <div class="card">

        <h2>Tiket #{{ $ticket->ticket_number }}</h2>

        <p>Status:
            <span class="status">
                {{ $ticket->status }}
            </span>
        </p>

        <a href="/ticket/{{ $ticket->event_id }}"
        class="btn">
            Lihat Tiket
        </a>

    </div>

    @endforeach

</div>

</body>
</html>