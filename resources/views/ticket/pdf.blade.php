<!DOCTYPE html>
<html>
<head>
<title>PDF Ticket</title>

<style>

body{
    font-family:Arial;
}

.ticket{
    background:#1d22b5;
    color:white;
    padding:40px;
    border-radius:20px;
}

.qr{
    width:150px;
}

</style>

</head>
<body>

<div class="ticket">

    <h1>SannTicket</h1>

    <h2>{{ $event->title }}</h2>

    <p>Date: 20-05-2026</p>

    <p>Gate: A</p>

    <p>Status: VALID</p>

    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=SannTicket"
    class="qr">

</div>

</body>
</html>