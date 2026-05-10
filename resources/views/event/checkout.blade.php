<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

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
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .top{
            display:flex;
            gap:20px;
        }

        .top img{
            width:300px;
            border-radius:20px;
        }

        .price{
            font-size:35px;
            color:#1d22b5;
            font-weight:bold;
        }

        .qty{
            display:flex;
            align-items:center;
            gap:15px;
            margin-top:20px;
        }

        .qty button{
            width:40px;
            height:40px;
            border:none;
            border-radius:50%;
            background:#1d22b5;
            color:white;
            font-size:20px;
        }

        input{
            width:100%;
            padding:15px;
            margin-top:15px;
            border-radius:15px;
            border:1px solid #ccc;
        }

        .btn{
            margin-top:20px;
            background:#f4d742;
            padding:15px;
            border:none;
            border-radius:20px;
            font-size:18px;
            font-weight:bold;
            width:100%;
            cursor:pointer;
        }

    </style>

</head>
<body>

<div class="navbar">
    SannTicket
</div>

<div class="container">

    <div class="box">

        <div class="top">

            <img src="/images/{{ $event['image'] }}">

            <div>

                <h1>{{ $event['title'] }}</h1>

                <div class="price">
                    Rp.{{ $event['price'] }}
                </div>

                <div class="qty">

                    <button onclick="minus()">-</button>

                    <h2 id="qty">1</h2>

                    <button onclick="plus()">+</button>

                </div>

            </div>

        </div>

        <hr>

        <h2>Data Pembeli</h2>

        <input type="text" placeholder="Nama Lengkap">

        <input type="email" placeholder="Email">

        <input type="text" placeholder="Nomor Handphone">

        <input type="text" placeholder="Provinsi">

        <a href="/payment/{{ $event['id'] }}" class="btn"
        style="display:block;text-align:center;text-decoration:none;color:black;">
            Pesan Sekarang
        </a>

    </div>

</div>

<script>

let qty = 1;

function plus(){

    qty++;

    document.getElementById('qty').innerHTML = qty;
}

function minus(){

    if(qty > 1){

        qty--;

        document.getElementById('qty').innerHTML = qty;
    }
}

</script>

</body>
</html>