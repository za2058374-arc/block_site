<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Story Details</title>

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: white;
            padding: 40px 0;
        }

        
        .story-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35);
            animation: fadeIn 0.7s ease;
        }

        
        .story-image {
            width: 100%;
            height: 420px;
            object-fit: cover;
        }

        
        .story-content {
            padding: 35px;
        }
        
        .story-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #facc15;
        }

        
        .author {
            color: #cbd5e1;
            font-size: 16px;
            margin-bottom: 25px;
        }

        
        .slug {
            display: inline-block;
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 14px;
            margin-bottom: 25px;
        }

        
        .story-text {
            color: #e2e8f0;
            line-height: 1.9;
            font-size: 17px;
        }

        
        .btn-back {
            display: inline-block;
            margin-bottom: 25px;
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            color: white;
            padding: 12px 22px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-back:hover {
            transform: translateY(-3px);
            color: white;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35);
        }

        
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

        
        .story-card {
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            gap: 25px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35);
        }

        
        .story-content {
            flex: 1;
            padding: 35px;
        }

        
        .story-image-box {
            width: 420px;
            min-height: 100%;
            overflow: hidden;
        }

        .story-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        
        @media(max-width:991px) {

            .story-card {
                flex-direction: column;
            }

            .story-image-box {
                width: 100%;
                height: 300px;
            }
        }
    </style>

</head>

<body>

    <div class="container">

        <?php

include 'db_connect.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "SELECT * FROM journal WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

       echo '
<a href="index.php" class="btn-back">
    ← Back
</a>

<div class="story-card">

    
    <div class="story-content">

        <h1 class="story-title">
            '.$row['title'].'
        </h1>

        <p class="author">
            ✍️ By <b>'.$row['name'].'</b>
        </p>

        <div class="slug">
            '.$row['slug'].'
        </div>

        <div class="story-text">
            '.$row['content'].'
        </div>

    </div>

    
    <div class="story-image-box">

        '.($row['file'] 
            ? '<img alt="No Image" src="'.$row['file'].'" class="story-image">'
            : '<div class="no-image">No Image</div>'
        ).'

    </div>

</div>

';

    } else {

        echo '
        <div class="alert alert-danger">
            Story not found.
        </div>
        ';

    }

} else {

    echo '
    <div class="alert alert-warning">
        No Story ID Provided.
    </div>
    ';

}

?>




    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>