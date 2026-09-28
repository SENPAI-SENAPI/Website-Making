<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Customer</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }


        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 10px;
            box-shadow:
                0 3px 10px rgba(0,0,0,0.1);
        }


        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 6px;
            font-weight: bold;
        }


        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }


        button {
            margin-top: 25px;
            padding: 12px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }


        .errors {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
        }


        .back {
            display: inline-block;
            margin-top: 20px;
        }

    </style>

</head>


<body>


<div class="container">

    <h1>
        Edit Customer
    </h1>


    <?php if (
        session()->getFlashdata('errors')
    ): ?>

        <div class="errors">

            <ul>

                <?php foreach (
                    session()->getFlashdata('errors')
                    as $error
                ): ?>

                    <li>
                        <?= esc($error) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <form
        action="<?= base_url(
            '/customers/update/' .
            $customer['id']
        ) ?>"
        method="post"
    >

        <?= csrf_field() ?>


        <label>
            Full Name
        </label>


        <input
            type="text"
            name="full_name"
            value="<?= old(
                'full_name',
                $customer['full_name']
            ) ?>"
        >


        <label>
            Email
        </label>


        <input
            type="email"
            name="email"
            value="<?= old(
                'email',
                $customer['email']
            ) ?>"
        >


        <label>
            Phone
        </label>


        <input
            type="text"
            name="phone"
            value="<?= old(
                'phone',
                $customer['phone']
            ) ?>"
        >


        <button type="submit">
            Update Customer
        </button>

    </form>


    <a
        class="back"
        href="<?= base_url('/customers') ?>"
    >
        ← Back to Customers
    </a>

</div>


</body>

</html>