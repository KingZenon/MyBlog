<?php
    include "layouts/navbar.php";

    include "dbconnect.php";

    if(isset($_GET['CID'])) {
        $CID = $_GET['CID'];
        $sql = "SELECT * FROM posts WHERE posts.category_id = :CID ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":CID", $CID);
        $stmt->execute();
        $posts = $stmt->fetchALL();
        // var_dump($posts);
    }else {
        // Feature Post
        $sql = "SELECT * FROM posts ORDER BY id DESC LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $featurePost = $stmt->fetch();
        // echo "<pre>";
        // var_dump($featurePost);
        // echo "</pre>";

        // 18446744073709551615 -> Biggest number of MYSql

        $sql = "SELECT * FROM posts ORDER BY id DESC LIMIT 18446744073709551615 OFFSET 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $posts = $stmt->fetchALL();
        // var_dump($posts);
    }
?>
        <!-- Page header with logo and tagline-->
        <header class="py-5 bg-light border-bottom mb-4">
            <div class="container">
                <div class="text-center my-5">
                    <h1 class="fw-bolder">Welcome to My Blogs</h1>
                    <p class="lead mb-0">Sharing environment for my daily routine and lifestyle.</p>
                </div>
            </div>
        </header>
        <!-- Page content-->
        <div class="container">
            <div class="row">
                <!-- Blog entries-->
                <div class="col-lg-8">
                    <?php
                        if(isset($_GET['CID'])) {

                        }else{
                    ?>
                    <!-- Featured blog post-->
                    <div class="card mb-4">
                        <a href="#!"><img class="card-img-top" src="admin/<?= $featurePost['image'] ?>" alt="..." /></a>
                        <div class="card-body">
                            <div class="small text-muted"><?= date('F d, Y',strtotime($featurePost['created_at'])) ?></div>
                            <h2 class="card-title"><?= $featurePost['title'] ?></h2>
                            <p class="card-text"><?= substr(strip_tags($featurePost['description']),0, 150) ?></p>
                            <a class="btn btn-primary" href="detail.php?id=<?=$featurePost['id']?>">Read more →</a>
                        </div>
                    </div>

                    <?php
                        }
                    ?>
                    <!-- Nested row for non-featured blog posts-->
                    <div class="row">
                        <?php
                            foreach($posts as $post){
                        ?>
                        <div class="col-lg-6">
                            <!-- Blog post-->
                            <div class="card mb-4">
                                <a href="#!"><img class="card-img-top" src="admin/<?= $post['image'] ?>" alt="..." /></a>
                                <div class="card-body">
                                    <div class="small text-muted"><?= date('F d, Y', strtotime($post['created_at']))  ?></div>
                                    <h2 class="card-title h4"><?= $post['title'] ?></h2>
                                    <p class="card-text"><?= substr(strip_tags($post['description']),0, 150) ?></p>
                                    <a class="btn btn-primary" href="detail.php?id=<?=$post['id']?>">Read more →</a>
                                </div>
                            </div>
                        </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
<?php
    include "layouts/footer.php";
?>
