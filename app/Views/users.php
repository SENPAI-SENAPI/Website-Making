<?php
/** @var array $users */
?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>User Accounts</title>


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
            max-width: 1000px;
            margin: 40px auto;
        }


        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }


        .add-button {
            background: #007bff;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 5px;
        }


        .add-button:hover {
            background: #0056b3;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow:
                0 3px 10px rgba(0,0,0,0.1);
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


        .avatar {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ddd;
        }


        .edit-button {
            background: #28a745;
            color: white;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 4px;
        }


        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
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


    <div class="top">

        <h1>
            User Accounts
        </h1>


        <a
            class="add-button"
            href="<?= base_url('/users/new') ?>"
        >
            + Add User
        </a>

    </div>


    <?php if (session()->getFlashdata('success')): ?>

        <div class="success">

            <?= esc(
                session()->getFlashdata('success')
            ) ?>

        </div>

    <?php endif; ?>


    <table>

        <thead>

            <tr>

                <th>
                    Avatar
                </th>

                <th>
                    Username
                </th>

                <th>
                    Full Name
                </th>

                <th>
                    Created At
                </th>

                <th>
                    Action
                </th>

            </tr>

        </thead>


        <tbody>

        <?php if (!empty($users)): ?>

            <?php foreach ($users as $user): ?>

                <tr>


                    <td>

                        <?php if (
                            !empty($user['avatar'])
                        ): ?>

                            <img
                                class="avatar"
                                src="<?= base_url(
                                    'uploads/avatars/' .
                                    $user['avatar']
                                ) ?>"
                                alt="User Avatar"
                            >

                        <?php else: ?>

                            <img
                                class="avatar"
                                src="<?= base_url(
                                    'images/placeholder.png'
                                ) ?>"
                                alt="No Avatar"
                            >

                        <?php endif; ?>

                    </td>


                    <td>
                        <?= esc(
                            $user['username']
                        ) ?>
                    </td>


                    <td>
                        <?= esc(
                            $user['full_name']
                        ) ?>
                    </td>


                    <td>
                        <?= esc(
                            $user['created_at']
                        ) ?>
                    </td>


                    <td>

                        <a
                            class="edit-button"
                            href="<?= base_url(
                                '/users/edit/' .
                                $user['id']
                            ) ?>"
                        >
                            Edit
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="5">
                    No users found.
                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>


</body>

</html>