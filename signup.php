<?php include "config.php"; ?>

<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO `sigup` (`id`, `name`, `email`, `password`) VALUES (NULL, '$name', '$email', '$password')";
     
    if (mysqli_query($conn, $sql)) {
        // echo "New record created successfully";
       header("Location: login.php");
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}




?>

<!DOCTYPE html>
<html>

<head>
    <title>Signup</title>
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

        /* Login Box */
        .login-box {
            width: 380px;
            padding: 35px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            backdrop-filter: blur(15px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
            animation: fadeIn 0.8s ease-in-out;
        }

        /* Title */
        .login-box h2 {
            text-align: center;
            color: #facc15;
            margin-bottom: 25px;
            font-weight: bold;
        }

        /* Inputs */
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

        .form-control:focus {
            box-shadow: 0 0 10px #facc15;
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        /* Button */
        .btn-login {
            background: #facc15;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            padding: 10px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #eab308;
            transform: scale(1.03);
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="login-box">

        <h2>📝 Signup</h2>

        <form method="POST" action="signup.php">

            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
            </div>

            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>

            <button class="btn btn-login w-100">Create Account</button>

        </form>

    </div>

</body>

</html>