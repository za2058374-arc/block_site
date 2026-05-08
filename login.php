<?php

include "config.php";

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = $_POST['email'];
    $password = $_POST['password'];

    // check user
    $sql = "SELECT * FROM `users` WHERE `email`='$email' AND `password`='$password' ";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) > 0){
        // user found
        session_start();
        $_SESSION['admin'] = $email;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
        }

        /* TOP ALERT */
        .top-alert {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            width: 400px;
            animation: slideDown 0.5s ease-in-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translate(-50%, -20px);
            }

            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }

        /* LOGIN BOX */
        .login-box {
            width: 380px;
            padding: 35px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            backdrop-filter: blur(15px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
        }

        /* TITLE */
        .login-box h2 {
            text-align: center;
            color: #facc15;
            margin-bottom: 25px;
            font-weight: bold;
        }

        /* INPUTS */
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px;
        }

        .form-control::placeholder {
            color: #cbd5e1;
        }

        /* BUTTON */
        .btn-login {
            background: #facc15;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            padding: 10px;
        }

        .btn-login:hover {
            background: #eab308;
            transform: scale(1.03);
        }
    </style>
</head>

<body>

    <!-- 🔥 TOP ERROR -->
    <?php if($error != "") { ?>
    <div class="top-alert">
        <div class="alert alert-danger alert-dismissible fade show shadow-lg" role="alert">
            <strong>⚠️ Error!</strong>
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php } ?>

    <!-- LOGIN BOX -->
    <div class="login-box">

        <h2>🔐 Login</h2>

        <form method="POST">

            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>

            <button class="btn btn-login w-100">Login</button>

        </form>

    </div>

</body>

</html>