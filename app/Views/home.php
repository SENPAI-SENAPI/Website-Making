<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - Home</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f8;
            color: #333;
        }

        nav {
            background: #222;
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 25px;
        }

        nav a:hover {
            color: #4CAF50;
        }

        .container {
            max-width: 1000px;
            margin: 60px auto;
            text-align: center;
            padding: 30px;
        }

        h1 {
            font-size: 45px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

    <nav>
        <a href="<?= base_url('/') ?>">Home</a> |
        <a href="<?= base_url('/index.php/about') ?>">About</a> |
        <a href="<?= base_url('/index.php/customers') ?>">Customers</a> |
        <a href="<?= base_url('/index.php/users') ?>">Users</a>
    </nav>

<div class="container">
    <div class="card">
        <h1>Project ng isang pogi</h1>

        <p>
            Welcome to my Project test website
        </p>

        <p>
            This system manages customer and staff account information.
        </p>
    </div>
</div>

</body>
</html>