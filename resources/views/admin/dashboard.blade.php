<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        a {
            display: inline-block;
            background: #0077b6;
            padding: 15px 20px;
            color: white;
            border-radius: 10px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<h1>Dashboard Admin</h1>

<p>Selamat datang, {{ auth()->user()->name }}</p>

<hr>

<h3>Menu</h3>

<a href="/admin/level/create">➕ Buat Level Baru + Semua Konten</a>

</body>
</html>
