<?php 
include "config.php";

// ✅ Add Animal
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $desc = $_POST['description'];

    $conn->query("INSERT INTO animals (name, description) VALUES ('$name','$desc')");
    header("Location: animals.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Animals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
        }

        /* Navbar */
        .navbar {
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px);
        }

        /* Card */
        .card {
            background: rgba(255, 255, 255, 0.05);
            border: none;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
        }

        /* Form */
        .form-box {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }

        /* Inputs */
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
        }

        .form-control::placeholder {
            color: #cbd5e1;
        }

        /* Button */
        .btn-custom {
            background: #facc15;
            border: none;
            border-radius: 20px;
            font-weight: bold;
        }

        .btn-custom:hover {
            background: #eab308;
        }

        .card h4,
        .card p {
            color: #ffffff;
        }

        .card h4 {
            color: #ffffff;
            font-weight: bold;
        }

        .card p {
            color: #cbd5e1;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand text-warning fw-bold" href="index.php">← Back</a>
        </div>
    </nav>

    <div class="container mt-5">

        <h2 class="text-warning mb-4">🐾 Animals</h2>

        <!-- 🔥 Add Animal Form -->
        <div class="form-box mb-5">
            <h5>Add New Animal</h5>

            <form method="POST">
                <div class="row">

                    <div class="col-md-4">
                        <input type="text" name="name" class="form-control" placeholder="Animal Name" required>
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="description" class="form-control" placeholder="Description" required>
                    </div>

                    <div class="col-md-2">
                        <button name="add" class="btn btn-custom w-100">Add</button>
                    </div>

                </div>
            </form>
        </div>

        <!-- 🔥 Animals List -->
        <div class="row">

            <?php
$result = $conn->query("SELECT * FROM animals ORDER BY id DESC");

while($row = $result->fetch_assoc()){
?>

            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h4>
                        <?php echo $row['name']; ?>
                    </h4>
                    <p>
                        <?php echo $row['description']; ?>
                    </p>
                </div>
            </div>

            <?php } ?>

        </div>

    </div>

</body>

</html>