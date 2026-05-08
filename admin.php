<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Admin Panel</title>

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.5);
        }

        .nav-link {
            color: #e2e8f0 !important;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #facc15 !important;
        }

        body {
            margin: 0;
            font-family: Arial;
            background: #0f172a;
            color: white;
        }


        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #1e293b, #0f172a);
            padding: 20px;
        }

        .sidebar h2 {
            color: #38bdf8;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            margin: 8px 0;
            text-decoration: none;
            border-radius: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            transform: translateX(5px);
        }


        .main {
            margin-left: 260px;
            padding: 20px;
        }


        .card-box {
            background: rgba(255, 255, 255, 0.06);
            padding: 20px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
            transition: 0.3s;
        }

        .card-box:hover {
            transform: translateY(-5px);
        }


        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .logout-btn {
            background: linear-gradient(135deg, #ff512f, #dd2476);
            border: none;
            padding: 8px 15px;
            border-radius: 10px;
            color: white;
        }
    </style>

</head>

<body>


    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand text-warning fw-bold">🌿 Nature World</a>

            <ul class="navbar-nav ms-auto flex-row gap-3">

            </ul>

        </div>
    </nav>









    <?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>


    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="#">Dashboard</a>
        <a href="journal.php">Journal Posts</a>
        <a href="author.php">Authors</a>
        <a href="categories.php">Categories</a>

    </div>


    <div class="main">

        <div class="topbar">
            <h4>Dashboard</h4>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>


        <div class="row g-3">

            <div class="col-md-4">
                <div class="card-box">
                    <h5>Total Users</h5>
                    <h2>120</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box">
                    <h5>Teachers</h5>
                    <h2>45</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box">
                    <h5>Students</h5>
                    <h2>75</h2>
                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

</body>

</html>