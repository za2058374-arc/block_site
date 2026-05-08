    
<?php  session_start(); ?>
<!DOCTYPE html>
<html>

<head>
    <title>Nature World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 80px 20px;
        }

        .hero h1 {
            font-size: 50px;
            font-weight: bold;
            color: #facc15;
        }

        .hero p {
            color: #cbd5e1;
            font-size: 18px;
        }

        /* Cards */
        .card {
            background: rgba(255, 255, 255, 0.05);
            border: none;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            padding: 40px;
            transition: 0.4s;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
        }

        /* Button */
        .btn-custom {
            background: #facc15;
            border: none;
            border-radius: 30px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: #eab308;
            transform: scale(1.05);
        }

        /* Animation */
        .fade-in {
            animation: fadeIn 1s ease-in-out;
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
        .card h2,
.card p{
    color: #ffffff;
}


/* MAIN CARD */
.modern-card{
    background: #ffffff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
}

/* HOVER EFFECT */
.modern-card:hover{
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

/* IMAGE */
.card-img{
    height: 220px;
    overflow: hidden;
    background: #f1f5f9;
}

.card-img img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s;
}

.modern-card:hover img{
    transform: scale(1.1);
}

/* NO IMAGE */
.no-image{
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-weight: 600;
}

/* BODY */
.card-body{
    padding: 18px;
}

.card-body h5{
    font-weight: 700;
    margin-bottom: 8px;
    color: #0f172a;
}

/* AUTHOR */
.author{
    font-size: 13px;
    color: #64748b;
    margin-bottom: 10px;
}

/* TEXT */
.text{
    font-size: 14px;
    color: #475569;
    margin-bottom: 12px;
}

/* BADGE */
.badge{
    background: linear-gradient(135deg,#38bdf8,#2563eb);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
}


/* BODY */
body{
    background: linear-gradient(135deg,#0f172a,#1e293b);
    min-height: 100vh;
    color: white;
    font-family: Arial, sans-serif;
}

/* CARD LINK */
.card-link{
    text-decoration: none;
}

/* MODERN CARD */
.modern-card{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 24px;
    overflow: hidden;
    transition: 0.4s ease;
    position: relative;
    height: 100%;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}

/* HOVER */
.modern-card:hover{
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0,0,0,0.45);
}

/* IMAGE */
.card-img{
    height: 240px;
    overflow: hidden;
    position: relative;
}

.card-img img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.5s ease;
}

.modern-card:hover .card-img img{
    transform: scale(1.12);
}

/* DARK OVERLAY */
.card-img::after{
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(15,23,42,0.7), transparent);
}

/* NO IMAGE */
.no-image{
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #334155;
    color: #cbd5e1;
    font-size: 18px;
    font-weight: bold;
}

/* CARD BODY */
.card-body{
    padding: 22px;
}

/* TITLE */
.card-body h5{
    color: #ffffff;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 10px;
}

/* AUTHOR */
.author{
    color: #facc15;
    font-size: 14px;
    margin-bottom: 14px;
    font-weight: 600;
}

/* TEXT */
.text{
    color: #cbd5e1;
    font-size: 15px;
    line-height: 1.7;
    margin-bottom: 18px;
}

/* BADGE */
.badge{
    background: linear-gradient(135deg,#38bdf8,#2563eb);
    color: white;
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* GRID SPACING */
.row.g-4{
    row-gap: 30px !important;
}


    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand text-warning fw-bold">🌿 Nature World</a>

        <ul class="navbar-nav ms-auto flex-row gap-3">

            <li class="nav-item">
                <a class="nav-link" href="animals.php">Animals</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="plants.php">Plants</a>
            </li>
            <li class="nav-item">
                    <a class="nav-link text-warning" href="login.php">
                        Admin 
                    </a>
                </li>
        </ul>

    </div>
</nav>

    
    <div class="hero fade-in">
        <h1>Welcome to Nature World</h1>
        <p>Discover amazing Animals and Plants 🌍</p>
    </div>
 
    <div class="container mt-4 fade-in">
        <div class="row g-4">



<?php

include 'db_connect.php';

$sql = "SELECT * FROM journal";
$result = mysqli_query($conn, $sql);

echo '<div class="container mt-4">';
echo '<div class="row g-4">';

while($row = mysqli_fetch_assoc($result)){

    echo '
    <div class="col-md-4" style="background: transparent;">

<a href="card_show.php?id='.$row['id'].'" class="card-link" style="text-decoration: none;">

<div class="modern-card">
<!-- IMAGE -->
<div class="card-img">
                '.($row['file'] 
                    ? '<img src="'.$row['file'].'" alt="No Image">'
                    : '<div class="no-image">No Image</div>'
                    ).'
                    </div>
                    
                    <!-- CONTENT -->
                    <div class="card-body">

                <h5>'.$row['title'].'</h5>
                
                <p class="author">By '.$row['name'].'</p>

                <p class="text">
                '.substr(strip_tags($row['content']),0,90).'...
                </p>

                <span class="badge">Published</span>
                
                </div>
                </a>

        </div>

    </div>
    
    ';
}

echo '</div>';
echo '</div>';

?>

            



</body>

</html>