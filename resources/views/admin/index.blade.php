<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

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
    padding:30px;
}

.btn{
    background:#f4d742;
    padding:12px 25px;
    border-radius:15px;
    text-decoration:none;
    color:black;
    font-weight:bold;
}

table{
    width:100%;
    background:white;
    margin-top:30px;
    border-collapse:collapse;
    border-radius:20px;
    overflow:hidden;
}

table th{
    background:#1d22b5;
    color:white;
    padding:15px;
}

table td{
    padding:15px;
    text-align:center;
}

img{
    width:120px;
    border-radius:10px;
}

.edit{
    background:orange;
    padding:10px 20px;
    border-radius:10px;
    color:white;
    text-decoration:none;
}

.delete{
    background:red;
    padding:10px 20px;
    border-radius:10px;
    color:white;
    text-decoration:none;
}

</style>

</head>
<body>

<div class="navbar">
    Admin SannTicket
</div>

<div class="container">

    <a href="/admin/create" class="btn">
        + Tambah Event
    </a>

    <div style="display:flex;gap:20px;margin-top:20px;">

    <div style="background:#1d22b5;color:white;padding:30px;border-radius:20px;flex:1;">

        <h2>Total Tiket</h2>

        <h1>{{ $ticketCount }}</h1>

    </div>

    <div style="background:#f4d742;padding:30px;border-radius:20px;flex:1;">

        <h2>Total User</h2>

        <h1>{{ $userCount }}</h1>

    </div>

</div>

    <table>

        <tr>

            <th>Image</th>

            <th>Title</th>

            <th>Category</th>

            <th>Price</th>

            <th>Action</th>

        </tr>

        @foreach($events as $event)

        <tr>

            <td>
                <img src="/images/{{ $event->image }}">
            </td>

            <td>{{ $event->title }}</td>

            <td>{{ $event->category }}</td>

            <td>Rp.{{ $event->price }}</td>

            <td>

                <a href="/admin/edit/{{ $event->id }}"
                class="edit">
                    Edit
                </a>

                <a href="/admin/delete/{{ $event->id }}"
                class="delete">
                    Delete
                </a>

            </td>

        </tr>

        @endforeach

    </table>

</div>

</body>
</html>