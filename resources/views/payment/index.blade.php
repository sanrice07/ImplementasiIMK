<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f2f2f2;
}

.navbar{
    background:#1d22b5;
    color:white;
    padding:15px;
    font-size:24px;
    font-weight:bold;
}

.container{
    padding:30px;
}

.box{
    background:white;
    padding:30px;
    border-radius:20px;
    margin-bottom:30px;
}

.title{
    background:#1d22b5;
    color:white;
    padding:15px;
    border-radius:15px;
    font-size:22px;
    font-weight:bold;
}

.item{
    padding:15px;
    font-size:20px;
}

.btn{
    background:#f4d742;
    padding:15px 30px;
    border-radius:20px;
    text-decoration:none;
    color:black;
    font-weight:bold;
    display:inline-block;
    margin-top:20px;
}

.qr{
    width:250px;
}

</style>

</head>
<body>

<div class="navbar">
    SannTicket
</div>

<div class="container">

    <div class="box">

        <div class="title">
            Transfer Bank
        </div>

        <div class="item">
            Bank BNI
        </div>

        <div class="item">
            Virtual Account:
            <b>{{ $va }}</b>
        </div>

        <a href="/payment-success/{{ $event['id'] }}"
        class="btn">
            Sudah Bayar
        </a>

    </div>

    <div class="box">

        <div class="title">
            E-Wallet
        </div>

        <div class="item">
            Scan QR Dummy
        </div>

        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=SannTicketPayment"
        class="qr">

        <br>

        <a href="/payment-success/{{ $event['id'] }}"
        class="btn">
            Sudah Bayar
        </a>

    </div>

</div>

</body>
</html>