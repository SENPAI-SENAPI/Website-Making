<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About - POS System</title>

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

        .container {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 40px;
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

    <h1>About the POS System</h1>

    <p>
        This is a basic Point-of-Sale system developed using
        CodeIgniter 4 and PHP.
    </p>

    <p>
        The current version uses static PHP arrays as temporary
        data sources for customer and user accounts.
    </p>

    <p>
        A database can be added in future versions of the system.
    </p>

</div>

</body>
</html>