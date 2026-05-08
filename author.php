<?php
include 'db_connect.php';

/* DELETE AUTHOR */
if(isset($_GET['delete_id'])){

    $id = intval($_GET['delete_id']);

    // 1. pehle image path le lo (delete file optional)
    $getImage = mysqli_query($conn, "SELECT profile_image FROM author WHERE id=$id");
    $row = mysqli_fetch_assoc($getImage);

    if($row){

        $imagePath = $row['profile_image'];

        // 2. delete record from database
        $delete = mysqli_query($conn, "DELETE FROM author WHERE id=$id");

        // 3. optional: delete image from folder
        if(file_exists($imagePath)){
            unlink($imagePath);
        }

        if($delete){
            echo "<script>
                alert('Author deleted successfully');
                window.location.href='author.php';
            </script>";
        } else {
            echo "<script>alert('Delete failed');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <title>Manage Authors</title>

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        /* Page Heading */
        .page-title {
            font-size: 42px;
            font-weight: 700;
            color: #071739;
        }

        /* Top Right User */
        .user-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-text h6 {
            margin: 0;
            font-weight: 700;
            color: #071739;
        }

        .user-text p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #334155;
        }

        /* Section */
        .section-title {
            font-size: 28px;
            font-weight: 700;
            color: #071739;
        }

        /* Button */
        .btn-author {
            background: #071739;
            color: #fff;
            padding: 12px 22px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-author:hover {
            background: #0f274f;
        }

        /* Card */
        .author-card {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
        }

        /* Table */
        .table {
            margin-top: 20px;
        }

        .table thead th {
            font-size: 13px;
            color: #111827;
            font-weight: 700;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 18px;
        }

        .table tbody td {
            vertical-align: middle;
            padding: 16px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        /* Author */
        .author-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-img {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #f1f5f9;
        }

        /* Actions */
        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #dbe1ea;
            background: #fff;
            margin-right: 8px;
        }

        .edit-btn {
            color: #2563eb;
        }

        .delete-btn {
            color: #ef4444;
        }
    </style>

</head>

<body>

    <?php include 'navbar.php'; ?>
    <div class="container py-4">

        <!-- Top -->
        <div class="d-flex justify-content-between align-items-start">

            <h1 class="page-title">Manage Authors</h1>

            <div class="user-box">

                <div class="user-text text-end">
                    <h6>Admin User</h6>
                    <p>Editor</p>
                </div>

                <div class="user-avatar">
                    A
                </div>

            </div>

        </div>

        <!-- Section Header -->
        <div class="d-flex justify-content-between align-items-center mt-4">

            <h2 class="section-title">Journal Authors</h2>

            <button class="btn-author" onclick="window.location.href='author_posts.php'">
                <i class="fa-solid fa-plus"></i>
                Add New Author
            </button>

        </div>

        <!-- Card -->
        <div class="author-card">

            <table class="table">

                <thead>
                    <tr>
                        <th>AUTHOR</th>
                        <th>DESIGNATION</th>
                        <th>BIO</th>
                        <th class="text-center">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                include 'db_connect.php';
                $sql = "SELECT * FROM author";
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>';
                        echo '<div class="author-info">';
                        echo '<img src="' . $row["profile_image"] . '" alt="Author Image" class="author-img">';
                        echo '<div>';
                        echo '<h6>' . $row["name"] . '</h6>';
                        echo '</div>';
                        echo '</div>';
                        echo '</td>';
                        echo '<td>' . $row["designation"] . '</td>';
                        echo '<td>' . $row["bio"] . '</td>';
                        echo '<td class="text-center">';
      echo '<a href="author_posts.php?edit_id='.$row['id'].'" 
class="action-btn edit-btn d-inline-flex align-items-center justify-content-center">
<i class="fa-solid fa-pen-to-square"></i>
</a>';
      echo '<a href="author.php?delete_id='.$row['id'].'" 
class="action-btn delete-btn d-inline-flex align-items-center justify-content-center"
onclick="return confirm(\'Are you sure you want to delete this author?\')">
<i class="fa-solid fa-trash"></i>
</a>';
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>No authors found.</td></tr>";
                }
                ?>

            </table>

        </div>

    </div>

</body>

</html>