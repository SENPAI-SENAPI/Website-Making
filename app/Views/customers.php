<?php
/** @var array $customers */
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Accounts</title>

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
            max-width: 1000px;
            margin: 40px auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        th,
        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        tr:hover {
            background: #f1f1f1;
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

        <h1>Customer Accounts</h1>


        <table>

            <thead>

                <tr>

                    <th>Full Name</th>

                    <th>Email</th>

                    <th>Phone</th>

                </tr>

            </thead>


            <tbody>

                <?php foreach ($customers as $customer): ?>

                    <tr>

                        <td>
                            <?= esc($customer['full_name']) ?>
                        </td>

                        <td>
                            <?= esc($customer['email']) ?>
                        </td>

                        <td>
                            <?= esc($customer['phone']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</body>

</html>