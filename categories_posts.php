<!-- <?php

include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO categories (name, description) VALUES ('$name', '$description')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: categories.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}




?>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Create Category</title>

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .card {
            width: 100%;
            max-width: 550px;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
            backdrop-filter: blur(10px);
        }

        .card-header {
            background: rgba(255,255,255,0.15);
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 22px;
            padding: 20px;
            border-bottom: none;
        }

        .card-body {
            background: rgba(255,255,255,0.95);
            padding: 25px;
        }

        label {
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            border: none;
            border-radius: 10px;
            padding: 10px 15px;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .btn-secondary {
            border-radius: 10px;
        }

        textarea, input {
            border-radius: 10px !important;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        ✨ Create New Category
    </div>

    <div class="card-body">
        <form action="categories_posts.php" method="POST">

            <div class="mb-3">
                <label for="name" class="form-label">Category Name</label>
                <input type="text" name="name" id="name" class="form-control"
                       placeholder="e.g. Architecture" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control"
                          rows="4" placeholder="What is this category about?"></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Create Category</button>
                <button type="button" class="btn btn-secondary w-100"
                        onclick="location.href='categories.php'">Cancel</button>
            </div>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html> -->



































































<?php
include 'db_connect.php';

$id = "";
$editData = null;

// 🔹 CHECK EDIT MODE
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "SELECT * FROM categories WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    $editData = mysqli_fetch_assoc($result);
}

// 🔥 INSERT OR UPDATE
if(isset($_POST['save'])){

    $name = $_POST['name'];
    $description = $_POST['description'];

    if($_POST['id'] != ""){
        // 🔴 UPDATE (NO NEW ROW)
        $id = $_POST['id'];

        $sql = "UPDATE categories 
                SET name='$name', description='$description' 
                WHERE id=$id";
    } else {
        // 🟢 INSERT (NEW ROW)
        $sql = "INSERT INTO categories (name, description)
                VALUES ('$name', '$description')";
    }

    mysqli_query($conn, $sql);

    header("Location: categories.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Create / Edit Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        /* FORM CARD */
        .card {
            border: none;
            border-radius: 20px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        /* TITLE */
        h3 {
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 25px;
        }

        /* INPUTS */
        .form-control {
            border-radius: 12px;
            padding: 12px;
        }

        /* PRIMARY BUTTON */
        .btn-primary {
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            border: none;
            padding: 10px 16px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #0ea5e9, #1d4ed8);
            transform: translateY(-2px);
        }

        /* BACK BUTTON */
        .btn-back {
            position: absolute;
            top: 20px;
            left: 20px;

            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: #fff;

            padding: 10px 16px;
            border-radius: 12px;

            text-decoration: none;
            font-weight: 600;

            display: inline-flex;
            align-items: center;
            gap: 8px;

            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
            transition: 0.3s ease;
        }

        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.4);
        }
    </style>
</head>

<body>

    <a href="categories.php" class="btn-back">
        <i class="fa fa-arrow-left"></i>
        Back
    </a>



    <div class="container mt-5" style="margin-top: 80px !important;">

        <div class="card p-4 shadow">

            <h3>
                <?php echo isset($_GET['id']) ? "Edit Category" : "Create Category"; ?>
            </h3>

            <form method="POST">

                <!-- hidden id -->
                <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

                <!-- NAME -->
                <div class="mb-3">
                    <label>Category Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $editData['name'] ?? ''; ?>"
                        required>
                </div>

                <!-- DESCRIPTION -->
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description"
                        class="form-control"><?php echo $editData['description'] ?? ''; ?></textarea>
                </div>

                <!-- BUTTON -->
                <button type="submit" name="save" class="btn btn-primary">
                    <?php echo isset($_GET['id']) ? "Update Category" : "Create Category"; ?>
                </button>

                <a href="categories.php" class="btn btn-secondary">Back</a>

            </form>

        </div>

    </div>

</body>

</html>