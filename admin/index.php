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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            font-family: 'Poppins', sans-serif;
            background: #F1E2D1;

            display: flex;
            justify-content: center;
            align-items: center;

            height: 100vh;

            background-image:
                linear-gradient(rgba(241, 226, 209, .90), rgba(241, 226, 209, .90)),
                url("../assets/images/cover.jpg");

            background-size: cover;
            background-position: center;

        }

        .login-box {

            width: 420px;

            background: white;

            padding: 45px;

            border-radius: 25px;

            box-shadow: 0 15px 40px rgba(0, 0, 0, .15);

            text-align: center;

            animation: fadeUp .8s ease;

        }

        .logo {

            width: 90px;

            margin-bottom: 10px;

        }

        h1 {

            font-family: 'Great Vibes', cursive;

            font-size: 48px;

            color: #810B38;

            margin-bottom: 5px;

        }

        .subtitle {

            color: #777;

            margin-bottom: 35px;

        }

        .input-group {

            position: relative;

            margin-bottom: 20px;

        }

        .input-group i {

            position: absolute;

            left: 18px;

            top: 50%;

            transform: translateY(-50%);

            color: #810B38;

        }

        .input-group input {

            width: 100%;

            padding: 15px 18px 15px 50px;

            border: 1px solid #ddd;

            border-radius: 15px;

            outline: none;

            transition: .3s;

            font-size: 15px;

        }

        .input-group input:focus {

            border-color: #810B38;

            box-shadow: 0 0 0 4px rgba(129, 11, 56, .12);

        }

        .togglePassword {

            position: relative;

            right: -250px;

            left: 120px;

            cursor: pointer;

        }

        button {

            width: 100%;

            padding: 15px;

            border: none;

            border-radius: 40px;

            background: #810B38;

            color: white;

            font-size: 16px;

            font-weight: 600;

            cursor: pointer;

            transition: .3s;

        }

        button:hover {

            background: #9A1347;

            transform: translateY(-3px);

        }

        .error {

            background: #FFE7E7;

            color: #C62828;

            padding: 12px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-size: 14px;

        }

        .footer {

            margin-top: 30px;

            color: #888;

            font-size: 13px;

        }

        @keyframes fadeUp {

            from {

                opacity: 0;
                transform: translateY(40px);

            }

            to {

                opacity: 1;
                transform: translateY(0);

            }

        }

        @media(max-width:480px) {

            .login-box {

                width: 90%;
                padding: 30px;

            }

            h1 {

                font-size: 40px;

            }

        }
    </style>

</head>

<body>

    <div class="login-box">

        <img src="../assets/images/logo-jawa.png" class="logo">

        <h1>Wedding Invitation</h1>

        <p class="subtitle">
            Admin Dashboard
        </p>

        <?php if ($error != "") { ?>

            <div class="error">

                <?= $error ?>

            </div>

        <?php } ?>

        <form method="POST">

            <div class="input-group">

                <i class="fa-solid fa-user"></i>

                <input
                    type="text"
                    name="username"
                    placeholder="Username"
                    required>

            </div>

            <div class="input-group">

                <i class="fa-solid fa-lock"></i>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Password"
                    required>

                <i class="fa-solid fa-eye togglePassword" id="togglePassword"></i>

            </div>

            <button
                type="submit"
                name="login">

                <i class="fa-solid fa-right-to-bracket"></i>

                Masuk Admin

            </button>

        </form>

        <div class="footer">

            © 2026 Wedding Invitation

        </div>

    </div>

    <script>
        const toggle = document.getElementById("togglePassword");

        const password = document.getElementById("password");

        toggle.addEventListener("click", function() {

            if (password.type === "password") {

                password.type = "text";

                toggle.classList.remove("fa-eye");

                toggle.classList.add("fa-eye-slash");

            } else {

                password.type = "password";

                toggle.classList.remove("fa-eye-slash");

                toggle.classList.add("fa-eye");

            }

        });
    </script>

</body>

</html>