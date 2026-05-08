<?php

include 'db_connect.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM journal WHERE id = $id";
    $result = mysqli_query($conn, $sql);

}

?>











<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>


body {
    background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    color: #fff;
    overflow-x: hidden;
    position: relative;
}

/* Table Row */
.table tbody tr {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(10px);
    border-radius: 18px;
    transition: 0.3s ease;
}

.table tbody tr:hover {
    transform: scale(1.01);
    background: rgba(255,255,255,0.10);
}







        body {
            background: #f5f7fb;
        }

        /* Card Container */
        .story-card {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h3 {
            font-weight: 700;
        }

        /* Button */
        .btn-create {
            background: #0d1b2a;
            color: #fff;
            border-radius: 10px;
            padding: 8px 15px;
        }

        .btn-create:hover {
            background: #1b263b;
            color: #fff;
        }

        /* Table style */
        .table thead {
            font-size: 13px;
            color: #777;
        }

        .table tbody tr {
            vertical-align: middle;
        }

        /* Image Box */
        .img-box {
            width: 60px;
            height: 60px;
            background: #eef1f5;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #999;
        }

        /* Category */
        .badge-cat {
            background: #eef2ff;
            color: #4a5bdc;
            padding: 6px 12px;
            border-radius: 8px;
        }

        /* Status */
        .badge-status {
            background: #d1f5dd;
            color: #1c8c4c;
            padding: 6px 12px;
            border-radius: 8px;
        }

        /* Buttons */
        .btn-edit {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 5px 12px;
            background: #fff;
        }

        .btn-delete {
            border: 1px solid red;
            color: red;
            border-radius: 8px;
            padding: 5px 12px;
            background: #fff;
        }

        .btn-delete:hover {
            background: red;
            color: #fff;
        }

        .btn-create {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Hover Effect */
        .btn-create:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
            background: linear-gradient(135deg, #38bdf8, #2563eb);
        }

        /* Click effect */
        .btn-create:active {
            transform: scale(0.98);
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">

        <div class="story-card">

            <!-- Header -->
            <div class="header">
                <h3>Manage Your Stories</h3>
                <button class="btn btn-create" onclick="location.href='journal_posts.php'">+ Create New
                    Post</button>
            </div>

            <!-- Table -->
            <table class="table">

                <thead>
                    <tr>
                        <th>COVER</th>
                        <th>STORY DETAILS</th>
                        <th>CATEGORY</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <?php

        include 'db_connect.php';
        $sql = "SELECT * FROM `journal`";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
            echo '<tbody>
            <tr>
                <td>
                    <div class="img-box">
                    '.($row['file'] ? '<img src="'.$row['file'].'" alt="No Image" style="width:100%; height:100%; object-fit:cover; border-radius:10px;">' : 'No Image').'
                    </div>
                </td>
                <td>
                    <h5>'.$row['title'].'</h5>
                    <p class="text-muted">By <b>'.$row['name'].'</b> <small>'.date("M d, Y").'</small></p>
                </td>
                <td><span class="badge-cat">Protraits</span></td>
                <td><span class="badge-status">Published</span></td>
                <td>
                    <a href="journal_posts.php?edit_id='.$row['id'].'" class="btn-edit" style="text-decoration:none;">
   Edit
</a>
    <a href="journal.php?id='.$row['id'].'" 
   class="btn-delete mx-2" style="text-decoration:none;"
   onclick="return confirm(\'Are you sure you want to delete this story?\')">
   Delete
</a>
                </td>
            </tr>
        </tbody>
        ';
        }


?>



            </table>

        </div>

    </div>

</body>

</html>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>

</html>