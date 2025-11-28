<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <style>
        body {
            background: #eef2f7;
            font-family: Arial;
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
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
        }
        label {
            font-size: 14px;
            margin-bottom: 4px;
            display: block;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            background: #3498db;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #2980b9;
        }
        .login {
            text-align: center;
            margin-top: 12px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Register</h2>

    <form action="<?= base_url('auth/register') ?>" method="POST">

        <label>Nama</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Role</label>
        <select name="role_id" required>
            <option value="1">Mahasiswa</option>
            <option value="2">Orangtua</option>
            <option value="3">Admin</option>
        </select>

        <button type="submit">Register</button>
    </form>

    <div class="login">
        Sudah punya akun? <a href="<?= base_url('auth/login') ?>">Login</a>
    </div>
</div>

</body>
</html>
