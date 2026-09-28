<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>POS System - Home</title>


    <style>

        * {
            box-sizing: border-box;
        }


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


        .card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow:
                0 3px 10px rgba(0,0,0,0.1);
        }


        h1 {
            font-size: 45px;
            margin-bottom: 10px;
        }


        .buttons {
            margin-top: 30px;
        }


        .button {
            display: inline-block;
            padding: 12px 20px;
            margin: 5px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }


        .button:hover {
            background: #0056b3;
        }

    </style>

</head>


<body>


<nav>

    <a href="<?= base_url('/') ?>">
        Home
    </a>

    <a href="<?= base_url('/about') ?>">
        About
    </a>

    <a href="<?= base_url('/customers') ?>">
        Customers
    </a>

    <a href="<?= base_url('/users') ?>">
        Users
    </a>

</nav>


<div class="container">

    <div class="card">

        <h1>
            Project ni Coralde, Mark Samuel
        </h1>


        <p>
            Welcome to my POS System.
        </p>


        <p>
            This system manages customer
            and staff account information.
        </p>


        <div class="buttons">

            <a
                class="button"
                href="<?= base_url('/customers') ?>"
            >
                Customer Accounts
            </a>


            <a
                class="button"
                href="<?= base_url('/users') ?>"
            >
                User Accounts
            </a>

        </div>

    </div>

</div>


</body>

</html>