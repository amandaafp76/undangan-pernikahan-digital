<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "admin123") {

        $_SESSION['login'] = true;

        header("Location: dashboard.php");
        exit;
    } else {

        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {

            height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            background: #F1E2D1;

        }

        .login-box {

            width: 400px;

            background: white;

            padding: 40px;

            border-radius: 20px;

            box-shadow: 0 10px 25px rgba(0, 0, 0, .15);

        }

        h2 {

            text-align: center;

            margin-bottom: 30px;

            color: #810B38;

        }

        input {

            width: 100%;

            padding: 14px;

            margin-bottom: 20px;

            border-radius: 10px;

            border: 1px solid #ccc;

        }

        button {

            width: 100%;

            padding: 15px;

            border: none;

            border-radius: 30px;

            background: #810B38;

            color: white;

            cursor: pointer;

            font-size: 16px;

        }

        .error {

            color: red;

            margin-bottom: 15px;

            text-align: center;

        }
    </style>

</head>

<body>

    <div class="login-box">

        <h2>Login Admin</h2>

        <?php if ($error != "") { ?>

            <p class="error"><?= $error ?></p>

        <?php } ?>

        <form method="POST">

            <input
                type="text"
                name="username"
                placeholder="Username"
                required>

            <input
                type="password"
                name="password"
                placeholder="Password"
                required>

            <button
                type="submit"
                name="login">

                Masuk

            </button>

        </form>

    </div>

</body>

</html>