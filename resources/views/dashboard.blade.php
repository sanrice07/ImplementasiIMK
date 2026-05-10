<!DOCTYPE html>
<html>
<head>
    <title>SannTicket</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f2f2f2;
        }

        .navbar{
            background:#1d22b5;
            padding:15px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            color:white;
        }

                .logo img{
            width:180px;
            border-radius:15px;
        }

        .search{
            width:40%;
            padding:10px;
            border-radius:20px;
            border:none;
        }

        .menu{
            display:flex;
            gap:15px;
            align-items:center;
        }

        .container{
            padding:20px;
        }

        .category{
            display:flex;
            gap:10px;
            margin-bottom:20px;
        }

        .category a{
            background:#f4d742;
            padding:10px 20px;
            border-radius:20px;
            text-decoration:none;
            color:black;
            font-weight:bold;
        }

        .banner{
            height:220px;
            border-radius:20px;
            background-size:cover;
            background-position:center;
            margin-bottom:30px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-size:50px;
            font-weight:bold;
            box-shadow:0 5px 15px rgba(0,0,0,0.3);
        }

        .event-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:25px;
        }

        .card{
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card img{
            width:100%;
            height:220px;
            object-fit:cover;
        }

        .card-body{
            padding:15px;
        }

        .card h3{
            margin:0;
            margin-bottom:10px;
        }

        .price{
            color:#1d22b5;
            font-size:22px;
            font-weight:bold;
        }

        .btn{
            display:block;
            margin-top:15px;
            text-align:center;
            background:#f4d742;
            padding:10px;
            border-radius:15px;
            text-decoration:none;
            color:black;
            font-weight:bold;
        }

        footer{
            margin-top:50px;
            background:#1d22b5;
            color:white;
            text-align:center;
            padding:30px;
        }

        .card:hover{
            transform:translateY(-10px);
        }

        body.dark{
            background:#121212;
            color:white;
        }

                .card{
            animation:fade 0.5s ease;
        }

        .splash{
    background:#f4d742;
    padding:15px;
    text-align:center;
    font-size:20px;
    font-weight:bold;
}

.card{
    transition:0.4s;
}

.card:hover{
    transform:translateY(-10px) scale(1.03);
}

        @keyframes fade{

            from{
                opacity:0;
                transform:translateY(20px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        @media(max-width:768px){

        .navbar{
            flex-direction:column;
            gap:15px;
        }

        .search{
            width:100%;
        }

        .category{
            flex-wrap:wrap;
        }

    }

    #loading{
    position:fixed;
    width:100%;
    height:100%;
    background:white;
    z-index:9999;
    display:flex;
    justify-content:center;
    align-items:center;
}

.loader{
    width:60px;
    height:60px;
    border:8px solid #ccc;
    border-top:8px solid #1d22b5;
    border-radius:50%;
    animation:spin 1s linear infinite;
}

@keyframes spin{
    100%{
        transform:rotate(360deg);
    }
}

    </style>
    
</head>
<body>

<div id="loading">

    <div class="loader"></div>

</div>

<div class="splash">

    Welcome To SannTicket 🎫

</div>
<div class="navbar">

        <div class="logo">

    <img src="{{ asset('images/logo.png') }}">

    </div>

    <form action="/search">

    <input type="text"
    name="search"
    class="search"
    placeholder="Search event...">

    </form>

    <div class="menu">
            <div title="Notifikasi">
    🔔
    </div>
            <a href="/my-ticket"
    style="text-decoration:none;color:white;">
    🎫
    </a>
        <a href="/profile"
    style="text-decoration:none;color:white;">
    👤
    </a>
    </div>

</div>

<div class="container">

    <div class="category">

        <a href="/dashboard">Beranda</a>

        <a href="/category/music">Music</a>

        <a href="/category/atraksi">Atraksi</a>

        <a href="/category/seminar">Seminar</a>

    </div>

    <div class="banner"
        style="background-image:url('/images/{{ $banner }}')">

        {{ $title }}

    </div>

    <div class="event-grid">

        @foreach($events as $event)

        <div class="card">

            <img src="/images/{{ $event['image'] }}">

            <div style="float:right;font-size:24px;">

                <a href="/favorite/{{ $event->id }}"
                style="text-decoration:none;">
                ❤️
                </a>

                </div>

                <h3>{{ $event['title'] }}</h3>

                <p>{{ ucfirst($event['category']) }}</p>

                <div class="price">
                    Rp.{{ $event['price'] }}
                </div>

                <a href="/event/{{ $event['id'] }}" class="btn">
                    Lihat Event
                </a>

            </div>

            <div style="margin-top:30px;">
            {{ $events->links() }}
        </div>

        </div>

        @endforeach

    </div>

</div>

<footer>

    © 2026 SannTicket - Pemesanan Tiket Event

</footer>

<script>

window.onload = function(){

    document.getElementById('loading').style.display='none';
}

</script>

</body>
</html>