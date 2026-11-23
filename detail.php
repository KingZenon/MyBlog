<?php
    include "layouts/navbar.php";

    include "dbconnect.php";

    $id = $_GET['id'];
    // echo $id;

    $sql = "SELECT posts.*, categories.name as c_name, users.name as u_name FROM posts INNER JOIN categories ON posts.category_id = categories.id INNER JOIN users ON posts.user_id = users.id WHERE posts.id = :postID";
    $stmt = $conn->prepare($sql);
    $stmt->BindParam(':postID',$id);
    $stmt->execute();
    $post = $stmt->fetch();
    // echo "<pre>";
    // var_dump($post);
    // echo "</pre>";
?>
        <!-- Page content-->
        <div class="container mt-5">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Post content-->
                    <article>
                        <!-- Post header-->
                        <header class="mb-4">
                            <!-- Post title-->
                            <h1 class="fw-bolder mb-1"><?= $post['title'] ?></h1>
                            <!-- Post meta content-->
                            <div class="text-muted fst-italic mb-2">Posted on <?= date('F d,Y', strtotime($post['created_at'])) ?> by <?= $post['u_name'] ?></div>
                            <!-- Post categories-->
                            <a class="badge bg-secondary text-decoration-none link-light" href="#!"><?= $post['c_name'] ?></a>
                        </header>
                        <!-- Preview image figure-->
                        <figure class="mb-4"><img class="img-fluid rounded" src="admin/<?= $post['image'] ?>" alt="..." /></figure>
                        <!-- Post content-->
                        <section class="mb-5">
                            <?= $post['description'] ?>
                        </section>
                    </article>
                </div>

<?php
    include "layouts/footer.php";
?>