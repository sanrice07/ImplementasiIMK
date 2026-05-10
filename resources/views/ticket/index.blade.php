<!DOCTYPE html>
<html>
<head>
<title>Tiket Digital</title>

<style>

body{
    margin:0;
    background:#f2f2f2;
    font-family:Arial;
}

.container{
    padding:40px;
}

.ticket{
    background:#1d22b5;
    color:white;
    border-radius:30px;
    overflow:hidden;
}

.ticket img{
    width:100%;
    height:350px;
    object-fit:cover;
}

.content{
    padding:30px;
}

.row{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
    font-size:24px;
}

.barcode{
    background:white;
    height:100px;
    margin-top:30px;
    border-radius:10px;
    display:flex;
    justify-content:center;
    align-items:center;
    color:black;
    font-size:40px;
    letter-spacing:10px;
}

.btn{
    display:block;
    width:200px;
    margin:30px auto;
    background:#f4d742;
    text-align:center;
    padding:15px;
    border-radius:20px;
    text-decoration:none;
    color:black;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="container">

    <div class="ticket">

        <img src="/images/{{ $event['image'] }}">

        <div class="content">

            <div class="row">
                <span>Nomor Tiket</span>
                <span>{{ $ticket }}</span>
            </div>

            <div class="row">
                <span>Date</span>
                <span>20-05-2026</span>
            </div>

            <div class="row">
                <span>Gate</span>
                <span>A</span>
            </div>

            <div class="barcode">
                |||||||||||||||||||||||
            </div>

        </div>

    </div>

    <a href="/dashboard" class="btn">
        Kembali
    </a>

        <a href="/ticket-pdf/{{ $event->id }}"
    class="btn">
        Download PDF
    </a>

</div>


</body>
</html>