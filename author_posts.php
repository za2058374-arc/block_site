<?php
include 'db_connect.php';

$edit_data = null;

/* GET DATA FOR EDIT */
if(isset($_GET['edit_id'])){

    $id = intval($_GET['edit_id']);

    $result = mysqli_query($conn, "SELECT * FROM author WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}

/* UPDATE DATA */
if(isset($_POST['update_author'])){

    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $bio = $_POST['bio'];

    $update = mysqli_query($conn,
        "UPDATE author SET 
        name='$name',
        designation='$designation',
        bio='$bio'
        WHERE id=$id"
    );

    if($update){
        echo "<script>
            alert('Author updated successfully');
            window.location.href='author.php';
        </script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
?>













<?php

include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $bio = $_POST['bio'];

    // Handle file upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_image']['tmp_name'];
        $fileName = $_FILES['profile_image']['name'];
        $fileSize = $_FILES['profile_image']['size'];
        $fileType = $_FILES['profile_image']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        // Sanitize file name
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;

        // Check if the file has one of the allowed extensions
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileExtension, $allowedExtensions)) {
            // Directory in which the uploaded file will be moved
            $uploadFileDir = './uploads/';
            $dest_path = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                // Insert author data into database
                $sql = "INSERT INTO author (name, designation, bio, profile_image) VALUES ('$name', '$designation', '$bio', '$dest_path')";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    // echo "New author created successfully";
                    header("Location: author.php");
                    exit();
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            } else {
                echo "There was an error moving the uploaded file.";
            }
        } else {
            echo "Upload failed. Allowed file types: " . implode(', ', $allowedExtensions);
        }
    } else {
        // echo "No file uploaded or there was an upload error.";
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Error!</strong> No file uploaded or there was an upload error.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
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

    <title>Create Author</title>

    <style>
        body {
            background: #f5f7fb;
            padding: 40px;
            font-family: Arial, sans-serif;
        }

        /* Main Card */
        .form-card,
        .image-card {
            background: #fff;
            border-radius: 20px;
            padding: 32px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Title */
        .page-title {
            font-size: 40px;
            font-weight: 700;
            color: #071739;
            margin-bottom: 30px;
        }

        /* Labels */
        .form-label {
            font-weight: 700;
            color: #334155;
            margin-bottom: 10px;
        }

        /* Inputs */
        .form-control {
            height: 55px;
            border-radius: 12px;
            border: 1px solid #dbe1ea;
            padding-left: 18px;
            font-size: 18px;
        }

        textarea.form-control {
            height: 160px;
            resize: none;
            padding-top: 15px;
        }

        /* Right Card */
        .image-title {
            font-size: 20px;
            font-weight: 700;
            color: #071739;
            margin-bottom: 25px;
        }

        /* Circle */
        .upload-circle {
            width: 150px;
            height: 150px;
            border: 2px dashed #dbe3ef;
            border-radius: 50%;
            margin: auto;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafcff;
        }

        /* Preview */
        .upload-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        /* File Input */
        .file-box {
            margin-top: 25px;
        }

        /* Small Text */
        .small-text {
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            margin-top: 15px;
        }

        .beautiful-btn {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 14px;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35);
        }

        /* Hover Effect */
        .beautiful-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.45);
            background: linear-gradient(135deg, #1d4ed8, #1e3a8a);
        }

        /* Click Effect */
        .beautiful-btn:active {
            transform: scale(0.97);
        }

        .btn-back {
            position: absolute;
            top: 20px;
            left: 20px;

            background: linear-gradient(135deg, #38bdf8, #2563eb);
            color: #fff;
            padding: 10px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;

            display: inline-flex;
            align-items: center;
            gap: 8px;

            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.25);
            transition: 0.3s ease;
            z-index: 999;
        }

        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.35);
            background: linear-gradient(135deg, #0ea5e9, #1d4ed8);
        }
    </style>

</head>

<body>


    <a href="author.php" class="btn-back">
        <i class="fa fa-arrow-left"></i>
        Back
    </a>



    <div class="container-fluid mt-5">
        <form method="POST" enctype="multipart/form-data">
            <h1 class="page-title">Create Author</h1>

            <div class="row g-4">

                <!-- Left Card -->
                <div class="col-lg-8">

                    <div class="form-card">

                        <!-- Author Name -->
                        <div class="mb-4">

                            <label class="form-label">
                                AUTHOR NAME
                            </label>

                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control"
                                    value="<?php echo $edit_data['name'] ?? ''; ?>" required>
                            </div>

                            <!-- <input type="text" class="form-control" placeholder="e.g. Chris Anderson" name="name" required> -->

                        </div>

                        <!-- Designation -->

                        <input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? ''; ?>">

                        <div class="mb-4">

                            <label class="form-label">
                                DESIGNATION / TITLE
                            </label>
                            <div class="mb-3">
                                <label>Designation</label>
                                <input type="text" name="designation" class="form-control"
                                    value="<?php echo $edit_data['designation'] ?? ''; ?>" required>
                            </div>
                            <!-- <input type="text" class="form-control" placeholder="e.g. Founder & Creative Lead" name="designation" required> -->

                        </div>

                        <!-- Bio -->
                        <div>

                            <label class="form-label">
                                AUTHOR BIO
                            </label>
                            <div class="mb-3">
                                <label>Bio</label>
                                <textarea name="bio"
                                    class="form-control"><?php echo $edit_data['bio'] ?? ''; ?></textarea>
                            </div>
                            <!-- <textarea class="form-control" placeholder="A brief biography of the author..." name="bio" required></textarea> -->

                        </div>

                    </div>

                </div>

                <!-- Right Card -->
                <div class="col-lg-4">

                    <div class="image-card">

                        <h3 class="image-title">
                            Profile Image
                        </h3>

                        <!-- Circle -->
                        <div class="upload-circle">

                            <img id="preview">

                        </div>

                        <!-- File -->
                        <div class="file-box">

                            <input type="file" class="form-control" accept="image/*" name="profile_image"
                                onchange="previewImage(event)">

                        </div>

                        <!-- Text -->
                        <p class="small-text">
                            Square (1:1) image is recommended.
                        </p>

                    </div>
                    <?php if(isset($edit_data)) { ?>
                    <button type="submit" name="update_author" class="btn btn-primary mt-3 w-100">
                        Update Author
                    </button>
                    <?php } else { ?>
                    <button type="submit" name="save_author" class="btn btn-success mt-3 w-100">
                        Save Author
                    </button>
                    <?php } ?>

                </div>

            </div>
        </form>
    </div>

    <script>

        function previewImage(event) {

            const image = document.getElementById('preview');

            image.src = URL.createObjectURL(event.target.files[0]);

            image.style.display = "block";
        }

    </script>

</body>

</html>