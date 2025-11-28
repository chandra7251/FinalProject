<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: #fff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            width: 330px;
        }
        h2 {
            margin: 0 0 15px;
            text-align: center;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #4caf50;
            color: #fff;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #3f9142;
        }
        .register {
            text-align: center;
            margin-top: 12px;
        }
        a {
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Login</h2>

    <form method="POST" action="<?= base_url('auth/login') ?>">
        <input type="text" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <button>Login</button>
    </form>

    <div class="register">
        Belum punya akun? <a href="<?= base_url('auth/register') ?>">Register</a>
    </div>
</div>

</body>
</html>
