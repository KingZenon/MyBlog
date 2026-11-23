<?php 

    include "../../dbconnect.php";

    $id = (int) ($_GET['id'] ?? 0);
    if ($id < 1) {
        header("Location:index.php?error=notfound");
        exit;
    }

    $sql = "SELECT * FROM categories WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $category = $stmt->fetch();

    if (!$category) {
        header("Location:index.php?error=notfound");
        exit;
    }

    $error = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = trim($_POST['name'] ?? '');

        if ($name == '') {
            $error = 'Category name is required.';
        } else {
            $sql = "UPDATE categories SET name = :name WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            header("Location:index.php");
            exit;
        }
    }

    include '../layouts/nav_sidebar.php';
?>

    <div class="container-fluid px-4">
            
            <div class="mt-3">
                <h3 class="mt-4 d-inline">Categories</h3>
                <a href="index.php" class="btn btn-danger float-end">Cancel</a>
            </div>

            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="index.php">Categories</a></li>
                <li class="breadcrumb-item active">Category Edit</li>
            </ol>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Edit Category
                </div>
                <div class="card-body">
                    <?php if ($error != ''): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <form action="edit.php?id=<?= $id ?>" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name ?? $category['name'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

<?php 
    include '../layouts/footer.php';
?>
