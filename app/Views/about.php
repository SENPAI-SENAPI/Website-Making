<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>About - POS System</title>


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


        .container {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow:
                0 3px 10px rgba(0,0,0,0.1);
        }


        h1 {
            margin-top: 0;
        }


        .feature {
            margin-top: 25px;
            padding: 20px;
            background: #f4f6f8;
            border-radius: 8px;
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

    <h1>
        About the POS System
    </h1>


    <p>
        This is a Point-of-Sale system developed
        using CodeIgniter 4 and PHP.
    </p>


    <p>
        The system manages customer and user
        account information using a MySQL database.
    </p>


    <div class="feature">

        <h3>
            TFA3 Features
        </h3>

        <ul>

            <li>
                Add new customer accounts
            </li>

            <li>
                Validate customer information
            </li>

            <li>
                Edit customer accounts
            </li>

            <li>
                Add new user accounts
            </li>

            <li>
                Validate unique usernames
            </li>

            <li>
                Edit user accounts
            </li>

            <li>
                Upload user profile pictures
            </li>

            <li>
                Validate JPG and PNG files
            </li>

            <li>
                Limit uploaded images to 2 MB
            </li>

            <li>
                Display user avatars
            </li>

        </ul>

    </div>


    <div class="feature">

        <h3>
            Technologies Used
        </h3>

        <p>
            PHP, CodeIgniter 4, MySQL,
            HTML, CSS and XAMPP.
        </p>

    </div>

</div>


</body>

</html>