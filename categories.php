<?php
include 'db_connect.php';

// check id
if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM categories WHERE id=$id";
    $result = mysqli_query($conn, $sql);


}
?>







<?php

include 'db_connect.php';

$sql = "SELECT * FROM categories";
$result = mysqli_query($conn, $sql);





?>










<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Categories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .container {
            max-width: 1000px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-weight: bold;
        }

        .user {
            text-align: right;
            font-size: 14px;
            opacity: 0.9;
        }

        .card {
            border: none;
            border-radius: 16px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(10px);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: transparent;
            border-bottom: none;
            padding: 0 0 15px 0;
        }

        .card-header h3 {
            margin: 0;
            font-weight: bold;
            color: #333;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            text-align: left;
            font-size: 12px;
            color: #777;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        tr:hover {
            background: #f7f9ff;
        }

        .slug {
            background: #eef1f5;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            color: #333;
        }

        .actions button {
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-right: 6px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 13px;
        }

        .edit {
            background: #fff;
        }

        .edit:hover {
            background: #e3f2fd;
        }

        .delete {
            border-color: #ff4d4d;
            color: #ff4d4d;
            background: #fff;
        }

        .delete:hover {
            background: #ffebee;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>
    <div class="container">

        <div class="header">
            <h2>📂 Categories</h2>
            <div class="user">
                Admin User<br><small>Editor</small>
            </div>
        </div>

        <div class="card">

            <div class="card-header">
                <h3>Organize Taxonomy</h3>
                <button class="btn-primary" onclick="location.href='categories_posts.php'">
                    + New Category
                </button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>
                            <?php echo $row['name']; ?>
                        </td>
                        <td><span class="slug">
                                <?php echo $row['slug']; ?>
                            </span></td>
                        <td>
                            <?php echo $row['description']; ?>
                        </td>
                        <td class="actions">
                            <button class="edit"
                                onclick="location.href='categories_posts.php?id=<?php echo $row['id']; ?>'">Edit</button>
                            <button class="delete"
                                onclick="if(confirm('Are you sure?')) location.href='categories.php?id=<?php echo $row['id']; ?>'">
                                Delete
                            </button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>

    </div>

</body>

</html>