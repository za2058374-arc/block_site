<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Navbar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        /* NAVBAR */
        .navbar-custom {
            background: linear-gradient(135deg, #0f172a, #111827);
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.4);
            padding: 12px 20px;
        }

        /* BRAND */
        .navbar-brand {
            color: #38bdf8 !important;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* LINKS */
        .nav-link {
            color: #cbd5e1 !important;
            margin: 0 8px;
            padding: 10px 14px !important;
            border-radius: 10px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* HOVER */
        .nav-link:hover {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
        }

        /* ACTIVE */
        .nav-link.active {
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            color: white !important;
        }

        /* USER BOX */
        .user-box {
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">

        <div class="container-fluid">

            <!-- BRAND -->
            <a class="navbar-brand" href="index.php">
                Home
            </a>

            <!-- TOGGLE -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU -->
            <div class="collapse navbar-collapse" id="navMenu">

                <ul class="navbar-nav me-auto">


                    <li class="nav-item">
                        <a class="nav-link" href="journal.php">
                            <i class="fa fa-book"></i> Journal
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="author.php">
                            <i class="fa fa-user"></i> Authors
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">
                            <i class="fa fa-list"></i> Categories
                        </a>
                    </li>

                </ul>

                <!-- USER -->
                <div class="user-box">
                    <div>
                        <small>Admin</small>
                    </div>
                    <div class="avatar">A</div>
                </div>

            </div>

        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>