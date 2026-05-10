<!DOCTYPE html>
<html>
<head>
    <title>{{ $event['title'] }}</title>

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

        .top{
            display:flex;
            gap:30px;
            background:white;
            padding:20px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .top img{
            width:400px;
            border-radius:20px;
        }

        .info{
            flex:1;
        }

        .price{
            font-size:35px;
            color:#1d22b5;
            font-weight:bold;
        }

        .btn{
            display:inline-block;
            margin-top:20px;
            background:#f4d742;
            padding:15px 30px;
            border-radius:20px;
            text-decoration:none;
            color:black;
            font-weight:bold;
        }

        .content{
            margin-top:30px;
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        h2{
            color:#1d22b5;
        }

        footer{
            margin-top:40px;
            background:#1d22b5;
            color:white;
            text-align:center;
            padding:20px;
        }

    </style>

</head>
<body>

<div class="navbar">
    SannTicket
</div>

<div class="container">

    <div class="top">

        <img src="/images/{{ $event['image'] }}">

        <div class="info">

            <h1>{{ $event['title'] }}</h1>

            <p>📍 Batam, Kepulauan Riau</p>

            <p>📅 20 - 23 Des 2025</p>

            <p>🎭 {{ ucfirst($event['category']) }}</p>

            <div class="price">
                Rp.{{ $event['price'] }}
            </div>

            <a href="/checkout/{{ $event['id'] }}" class="btn">
                Beli Tiket
            </a>

        </div>

    </div>

    <div class="content">

        <h2>Deskripsi</h2>

        <p>
            Event {{ $event['title'] }} merupakan acara spesial
            dengan penampilan menarik dan hiburan terbaik.
            Nikmati pengalaman event yang seru dan menyenangkan.
        </p>

        <h2>Syarat & Ketentuan</h2>

        <ul>

            <li>Tiket hanya berlaku 1 kali masuk</li>

            <li>Dilarang membawa barang berbahaya</li>

            <li>Tidak dapat refund</li>

            <li>Wajib menjaga ketertiban</li>

        </ul>

    </div>

</div>

<div class="content">

    <h2>Komentar Pengunjung</h2>

    <form action="/comment/{{ $event->id }}"
    method="POST">

        @csrf

        <textarea
        name="comment"
        style="width:100%;height:100px;border-radius:15px;padding:15px;"></textarea>

        <button class="btn">
            Kirim Komentar
        </button>

    </form>

</div>

<footer>
    © 2026 SannTicket
</footer>

</body>
</html>