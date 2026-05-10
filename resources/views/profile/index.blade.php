<!DOCTYPE html>
<html>
<head>
<title>Profile</title>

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
    width:500px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.photo{
    width:140px;
    height:140px;
    border-radius:50%;
    object-fit:cover;
    display:block;
    margin:auto;
    border:5px solid #f4d742;
}

input{
    width:100%;
    padding:15px;
    margin-top:15px;
    border-radius:15px;
    border:1px solid #ccc;
}

button{
    margin-top:20px;
    width:100%;
    padding:15px;
    border:none;
    border-radius:20px;
    background:#f4d742;
    font-size:18px;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="navbar">
    Profile User
</div>

<div class="container">

    @if($user->photo)

        <img src="/images/{{ $user->photo }}"
        class="photo">

    @else

        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
        class="photo">

    @endif

    <form action="/profile/update"
    method="POST"
    enctype="multipart/form-data">

        @csrf

        <input type="text"
        name="name"
        value="{{ $user->name }}">

        <input type="email"
        name="email"
        value="{{ $user->email }}">

        <input type="file"
        name="photo">

        <button type="submit">
            Update Profile
        </button>

    </form>

</div>

</body>
</html>