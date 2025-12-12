<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <style>
        body { font-family: sans-serif; background: #eef2f3; padding: 40px; }
        .box {
            width: 350px; margin: auto; background: white; padding: 25px;
            border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        input { width: 100%; padding: 10px; margin-top: 10px; }
        button {
            width: 100%; padding: 12px; background: #0077b6; color: white; 
            border: none; border-radius: 5px; margin-top: 20px; cursor: pointer;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Login Admin</h2>

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    <form action="/admin/login" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email">

        <label>Password</label>
        <input type="password" name="password">

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
