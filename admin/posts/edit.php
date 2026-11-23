<?php 
session_start();
if($_SESSION['user_id']) {
    include "../../dbconnect.php";
    $sql = "SELECT * FROM categories";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll();
    // var_dump($categories);

    $id = $_GET['id'];
    echo $id;

    $sql = "SELECT * FROM posts WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":id",$id);
    $stmt->execute();
    $post = $stmt->fetch();
    // var_dump($post);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // echo "<pre>";
        // var_dump($_POST);
        // var_dump($_FILES);
        // echo "</pre>";
        $title = $_POST['title'];
        $category_id = $_POST['category_id'];
        $description = $_POST['description'];
        $user_id = 1;

        $imageArray = $_FILES['image'];

        if(isset($imageArray) && $imageArray['size'] > 0) {
            $dir = "../images/";
            $imageDir = $dir.$imageArray['name'];   //  ../iamges/1.jpg is the actual place to store file
            $image = 'images/'.$imageArray['name'];   //  images/1.jpg is the pathway to store in database

            $tmp_name = $imageArray['tmp_name'];
            move_uploaded_file($tmp_name, $imageDir);
        }else {
            $image = $_POST['old_image'];
        }

        $sql = "UPDATE posts SET title = :title, image = :image, description = :description, category_id = :categoryID, user_id = :userID WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id',$id);
        $stmt->bindParam(':title',$title);
        $stmt->bindParam(':image',$image);
        $stmt->bindParam(':description',$description);
        $stmt->bindParam(':categoryID',$category_id);
        $stmt->bindParam(':userID',$user_id);
        $stmt->execute();

        header("location: index.php");
    }

    include '../layouts/nav_sidebar.php';
?>

    <div class="container-fluid px-4">
            
            <div class="mt-3">
                <h3 class="mt-4 d-inline">Posts</h3>
                <a href="index.php" class="btn btn-danger float-end">Cancel</a>
            </div>
            
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="index.php">Posts</a></li>
                <li class="breadcrumb-item active">Post Edit</li>

            </ol>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Create Posts
                </div>
                <div class="card-body">
                    <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?= $post['title'] ?>">
                        </div>
                        <div class="mb-3">
                            <label for="category_id">Categories</label>
                            <select class="form-select" id="category_id" name="category_id" aria-label="Default select example">
                                <option selected>Choose....</option>
                                <?php
                                    foreach ($categories as $category) {
                                ?>
                                    <option value="<?= $category['id'] ?>" <?= ($post['category_id']==$category['id']) ? 'selected' : ''; ?>><?= $category['name'] ?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="image-tab" data-bs-toggle="tab" data-bs-target="#image-tab-pane" type="button" role="tab" aria-controls="image-tab-pane" aria-selected="true">Image</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="new_image-tab" data-bs-toggle="tab" data-bs-target="#new_image-tab-pane" type="button" role="tab" aria-controls="new_image-tab-pane" aria-selected="false">New Image</button>
                                </li>
    
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                                    <img src="../<?= $post['image'] ?>" alt="" class="my-3" width="150">
                                    <input type="hidden" name="old_image" id="" value="<?= $post['image'] ?>">
                                </div>
                                <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                                    <input type="file" class="form-control my-3" id="image" name="image">
                                </div>
                                
                            </div>
                            <input type="file" class="form-control" id="image" name="image">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" class="form-control" id="description"><?= $post['description'] ?></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <script>
      $('#description').summernote({
        placeholder: 'Hello stand alone ui',
        tabsize: 2,
        height: 120,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]
      });
    </script>
<?php 
    include '../layouts/footer.php';
    }else {
    header("location: ../login.php");
}
?>