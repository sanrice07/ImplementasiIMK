<!DOCTYPE html>
<html>
<head>
    <title>Login - SannTicket</title>

    <style>
        body{
            background:#1d22b5;
            font-family:Arial;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            margin:0;
        }

        .box{
            width:350px;
            color:white;
        }

        h1{
            text-align:center;
        }

        input{
            width:100%;
            padding:15px;
            margin-top:10px;
            margin-bottom:15px;
            border:none;
            border-radius:20px;
            font-size:16px;
        }

        button{
            width:100%;
            padding:15px;
            border:none;
            border-radius:20px;
            background:#f4d742;
            font-size:20px;
            font-weight:bold;
            cursor:pointer;
        }

        a{
            color:white;
            text-decoration:none;
        }

    </style>
</head>
<body>

<div class="box">

    <h1>SannTicket Login</h1>

    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form action="/login-user" method="POST">
        @csrf

        <input type="email" name="email" placeholder="Email">

        <input type="password" name="password" placeholder="Password">

        <button type="submit">
            Login
        </button>

    </form>

    <br>

    <a href="/register">
        Belum punya akun? Register
    </a>

</div>

</body>
</html>