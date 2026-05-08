<?php

include 'db_connect.php';

$edit_data = null;

if(isset($_GET['edit_id'])){

    $id = intval($_GET['edit_id']);

    $result = mysqli_query($conn, "SELECT * FROM journal WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}

?>












<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = $_POST['title'];
    $slug = $_POST['slug'];
    $content = $_POST['content'];
    $author = $_POST['author'];
    $authors = $_POST['author'];


    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    $folder = "uploads/" . time() . "_" . $image_name;
    move_uploaded_file($image_tmp, $folder);






    if(isset($_POST['edit_id']) && $_POST['edit_id'] != ""){

    $id = intval($_POST['edit_id']);

    $sql = "UPDATE journal 
            SET title='$title',
                slug='$slug',
                content='$content',
                file='$folder',
                name='$author'
            WHERE id=$id";

} else {

    $sql = "INSERT INTO journal (title, slug, content, file, name, authors)
            VALUES ('$title', '$slug', '$content', '$folder', '$author', '$author')";
}








    // EDIT MODE CHECK
    // if(isset($_POST['edit_id']) && $_POST['edit_id'] != ""){

    //     $id = intval($_POST['edit_id']);

    //     $sql = "UPDATE journal 
    //             SET title='$title', slug='$slug', content='$content', file='$folder'
    //             WHERE id=$id";

    // } else {
    //     $sql = "INSERT INTO journal (title, slug, content, file, name)
    //     VALUES ('$title', '$slug', '$content', '$folder', '$author')";

    //     // $sql = "INSERT INTO journal (title, slug, content, file)
    //     //         VALUES ('$title', '$slug', '$content', '$folder')";
    // }

    mysqli_query($conn, $sql);

    header("Location: journal.php");
    exit();
}














// include 'db_connect.php';

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {

//     $title = $_POST['title'];
//     $slug = $_POST['slug'];
//     $content = $_POST['content'];
//     $author = $_POST['author'];

//     // IMAGE
//     $image_name = $_FILES['image']['name'];
//     $image_tmp = $_FILES['image']['tmp_name'];

//     // safe unique name
//     $new_name = time() . "_" . $image_name;

//     $folder = "uploads/" . $new_name;

//     // CHECK folder exists (IMPORTANT SAFETY)
//     if (!file_exists("uploads")) {
//         mkdir("uploads", 0777, true);
//     }

//     // UPLOAD
//     if (move_uploaded_file($image_tmp, $folder)) {

//         $sql = "INSERT INTO journal (title, slug, content, file)
//                 VALUES ('$title', '$slug', '$content', '$folder')";

//         mysqli_query($conn, $sql);

//         echo "<script>alert('Post uploaded successfully');</script>";

//     } else {
//         echo "Image upload failed!";
//     }
// }

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Create & Publish Story</title>

    <style>
        /* Background */
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
            font-family: Arial, sans-serif;
        }

        /* Layout */
        .wrapper {
            width: 100%;
            max-width: 1100px;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* Glass Card */
        .card-glass {
            flex: 1;
            min-width: 320px;
            border: none;
            border-radius: 20px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            color: #fff;
        }

        /* Right card */
        .card-box {
            flex: 1;
            min-width: 320px;
            padding: 25px;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Titles */
        .page-title {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            width: 100%;
        }

        /* Inputs */
        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 12px;
        }

        /* Glass inputs */
        .glass-input {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: #fff;
        }

        .glass-input::placeholder {
            color: #ddd;
        }

        /* Buttons */
        .btn-post {
            background: #ffd369;
            border: none;
            padding: 10px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-post:hover {
            background: #ffb703;
        }

        .btn-submit {
            background: #0d1b3d;
            color: white;
            width: 100%;
            border-radius: 12px;
            padding: 12px;
            font-weight: bold;
            border: none;
        }

        .btn-submit:hover {
            background: #08102b;
        }

        /* Labels */
        label {
            font-size: 12px;
            font-weight: bold;
            color: #6c757d;
        }
    </style>

</head>

<body>

    </div>

    <div class="container">

        <h1 class="page-title">Create & Publish Story</h1>


        <form action="journal_posts.php" method="POST" enctype="multipart/form-data">
            <div class="wrapper">

                <!-- LEFT: STORY FORM -->
                <div class="card-glass">

                    <h3>✍️ Draft Your Narrative</h3>
                    <input type="text" name="title" placeholder="Enter a compelling title"
                        value="<?php echo $edit_data['title'] ?? ''; ?>" class="form-control glass-input mb-3" required>

                    <input type="text" name="slug" placeholder="the-art-of-minimalism"
                        value="<?php echo $edit_data['slug'] ?? ''; ?>" class="form-control glass-input mb-3" required>

                    <textarea name="content" class="form-control glass-input mb-3" rows="6"
                        placeholder="Begin your story here..."><?php echo $edit_data['content'] ?? ''; ?></textarea>

                    <input type="hidden" name="edit_id" value="<?php echo $edit_data['id'] ?? ''; ?>">

                </div>
                <!-- RIGHT: PUBLISHING -->
                <div class="card-box">

                    <div class="title mb-3 fw-bold">Publishing</div>

                    <!-- Author -->
                    <div class="mb-3">
                        <label>AUTHOR</label>

                        <select class="form-select" name="author" id="author">
                            <option disabled>Select an author</option>

                            <option value="Chris Anderson" <?php if(($edit_data['name'] ?? '' )=="Chris Anderson" )
                                echo "selected" ; ?>>
                                Chris Anderson
                            </option>

                            <option value="Abid" <?php if(($edit_data['name'] ?? '' )=="Abid" ) echo "selected" ; ?>>
                                Abid
                            </option>
                        </select>
                        <!-- <select class="form-select" name="author" id="author">
                            <option>Select an author</option>
                            <option value="Chris Anderson">Chris Anderson</option>
                            <option value="Abid">Abid</option>
                        </select> -->
                    </div>


                    <!-- Category -->
                    <div class="mb-3">
                        <label>CATEGORY</label>

                        <select class="form-select" name="category">
                            <option disabled>Select a category</option>

                            <option value="Animals" <?php if(($edit_data['category'] ?? '' )=="Animals" )
                                echo "selected" ; ?>>
                                Animals
                            </option>

                            <option value="Plants" <?php if(($edit_data['category'] ?? '' )=="Plants" ) echo "selected"
                                ; ?>>
                                Plants
                            </option>

                            <option value="Portraits" <?php if(($edit_data['category'] ?? '' )=="Portraits" )
                                echo "selected" ; ?>>
                                Portraits
                            </option>
                        </select>
                        <!-- <select class="form-select">
                            <option>Select a category</option>
                            <option>Animals</option>
                            <option>Plants</option>
                            <option>Portraits</option>
                        </select> -->
                    </div>

                    <!-- Image -->
                    <div class="mb-3">
                        <label>FEATURED IMAGE</label>
                        <input type="file" class="form-control" name="image" id="image">
                        <div class="small text-muted mt-1">Recommended: 1200×800px</div>
                    </div>

                    <!-- Toggle -->
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" checked>
                        <label class="form-check-label">Publish Immediately</label>
                    </div>

                    <!-- Button -->
                    <button class="btn-submit">Release Story</button>

                </div>

            </div>
        </form>

    </div>

</body>

</html>