<?php 
session_start();
if($_SESSION['user_id'] && $_SESSION['user_role'] == 'admin'){
    include "../../dbconnect.php";

    $sql = "SELECT id, name FROM categories ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id < 1) {
            header("Location:index.php?error=notfound");
            exit;
        }

        $sql = "SELECT COUNT(*) FROM posts WHERE category_id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->fetchColumn() > 0) {
            header("Location:index.php?error=used");
            exit;
        }

        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        header("Location:index.php");
        exit;
    }

    include "../layouts/nav_sidebar.php";
?>

    <main>
        <div class="container-fluid px-4">
            
            <div class="mt-5">
                <h1 class="mt-4 d-inline">Categories</h1>
                <a href="create.php" class="btn btn-primary float-end">Create Category</a>
            </div>

            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Categories</li>
            </ol>

            <?php if (($_GET['error'] ?? '') == 'used'): ?>
                <div class="alert alert-danger">This category is used by posts and cannot be deleted.</div>
            <?php elseif (($_GET['error'] ?? '') == 'notfound'): ?>
                <div class="alert alert-danger">Category not found.</div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Categories
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                                $j = 1;
                                foreach ($categories as $category) {
                            ?>

                                <tr>
                                    <td><?= $j++ ?></td>
                                    <td><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-nowrap">
                                        <button type="button" class="btn btn-danger btn-sm delete" data-id="<?= $category['id'] ?>" data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</button>
                                        <a href="edit.php?id=<?= $category['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    </td>
                                </tr>

                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-light">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Delete</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h2>Are you sure to delete?</h2>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <form action="index.php" method="post">
                        <input type="hidden" name="id" id="delete-id">
                        <button type="submit" class="btn btn-danger">Yes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('deleteModal').addEventListener('show.bs.modal', function(event) {
            document.getElementById('delete-id').value = event.relatedTarget.getAttribute('data-id');
        });
    </script>

<?php 
    include '../layouts/footer.php';
}else{
    header('location: ../index.php');
}
?>
