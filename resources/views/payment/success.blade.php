<!DOCTYPE html>
<html>
<head>
<title>Success</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
    margin:0;
}

.container{
    padding:50px;
}

.box{
    background:#1d22b5;
    color:white;
    padding:50px;
    border-radius:30px;
    text-align:center;
}

.check{
    width:100px;
    height:100px;
    background:#f4d742;
    border-radius:50%;
    margin:auto;
    font-size:60px;
    line-height:100px;
    color:black;
}

.btn{
    display:inline-block;
    margin-top:30px;
    background:#f4d742;
    padding:15px 30px;
    border-radius:20px;
    text-decoration:none;
    color:black;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="container">

    <div class="box">

        <div class="check">
            ✔
        </div>

        <h1>Pembayaran Berhasil</h1>

        <h2>Rp.{{ $event['price'] }}</h2>

        <p>No Transaksi: {{ $transaction }}</p>

        <a href="/ticket/{{ $event['id'] }}"
        class="btn">
            Lihat Tiket
        </a>

    </div>

</div>

</body>
</html>