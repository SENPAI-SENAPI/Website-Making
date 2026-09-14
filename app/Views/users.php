<?php
/** @var array $users */
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Accounts</title>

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

        <h1>User Accounts</h1>


        <table>

            <thead>

                <tr>

                    <th>Username</th>

                    <th>Full Name</th>

                    <th>Created At</th>

                </tr>

            </thead>


            <tbody>

                <?php foreach ($users as $user): ?>

                    <tr>

                        <td>
                            <?= esc($user['username']) ?>
                        </td>

                        <td>
                            <?= esc($user['full_name']) ?>
                        </td>

                        <td>
                            <?= esc($user['created_at']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</body>

</html>