<!DOCTYPE html>
<html>
<head>
<title>Edit Event</title>

<style>

body{
    background:#f2f2f2;
    font-family:Arial;
}

.container{
    width:500px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:20px;
}

input,textarea,select{
    width:100%;
    padding:15px;
    margin-top:15px;
    border-radius:10px;
    border:1px solid #ccc;
}

img{
    width:100%;
    margin-top:20px;
    border-radius:15px;
}

button{
    margin-top:20px;
    width:100%;
    padding:15px;
    border:none;
    border-radius:15px;
    background:#f4d742;
    font-size:18px;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="container">

    <h1>Edit Event</h1>

    <form action="/admin/update/{{ $event->id }}"
    method="POST"
    enctype="multipart/form-data">

        @csrf

        <input type="text"
        name="title"
        value="{{ $event->title }}">

        <select name="category">

            <option value="music">Music</option>

            <option value="atraksi">Atraksi</option>

            <option value="seminar">Seminar</option>

        </select>

        <input type="text"
        name="price"
        value="{{ $event->price }}">

        <img src="/images/{{ $event->image }}">

        <input type="file"
        name="image">

        <textarea
        name="description">{{ $event->description }}</textarea>

        <button type="submit">
            Update Event
        </button>

    </form>

</div>

</body>
</html>