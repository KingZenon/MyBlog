<?php 

    session_start();
    include "../../dbconnect.php";

    if (!isset($_SESSION['users_delete_token'])) {
        $_SESSION['users_delete_token'] = bin2hex(random_bytes(32));
    }

    $sql = "SELECT id, name, email, roles FROM users ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $token = $_POST['token'] ?? '';

        if (!is_string($token) || !hash_equals($_SESSION['users_delete_token'], $token)) {
            header('Location:index.php?error=invalid');
            exit;
        }
        if (!$id || $id < 1) {
            header('Location:index.php?error=notfound');
            exit;
        }

        $sql = "SELECT roles FROM users WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch();

        if (!$user) {
            header('Location:index.php?error=notfound');
            exit;
        }
        if ($user['roles'] != 'author') {
            header('Location:index.php?error=admin');
            exit;
        }

        $sql = "SELECT COUNT(*) FROM posts WHERE user_id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->fetchColumn() > 0) {
            header('Location:index.php?error=used');
            exit;
        }

        $sql = "DELETE FROM users WHERE id = :id AND roles = 'author' AND NOT EXISTS (SELECT 1 FROM posts WHERE user_id = :postId)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':postId', $id, PDO::PARAM_INT);
        $stmt->execute();

        header('Location:index.php?' . ($stmt->rowCount() ? 'deleted=1' : 'error=used'));
        exit;
    }

    include "../layouts/nav_sidebar.php";
?>

    <main>
        <div class="container-fluid px-4">
            
            <div class="mt-5">
                <h1 class="mt-4 d-inline">Users</h1>
                <a href="create.php" class="btn btn-primary float-end">Create User</a>
            </div>

            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Users</li>
            </ol>

            <?php if (($_GET['error'] ?? '') == 'notfound'): ?>
                <div class="alert alert-danger">User not found.</div>
            <?php elseif (($_GET['updated'] ?? '') == '1'): ?>
                <div class="alert alert-success">User updated.</div>
            <?php elseif (($_GET['deleted'] ?? '') == '1'): ?>
                <div class="alert alert-success">User deleted.</div>
            <?php elseif (($_GET['error'] ?? '') == 'used'): ?>
                <div class="alert alert-danger">This user is an author of posts and cannot be deleted.</div>
            <?php elseif (($_GET['error'] ?? '') == 'admin'): ?>
                <div class="alert alert-danger">Only author accounts can be deleted without a signed-in account check.</div>
            <?php elseif (($_GET['error'] ?? '') == 'invalid'): ?>
                <div class="alert alert-danger">Invalid delete request.</div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Users
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                                $j = 1;
                                foreach ($users as $user) {
                            ?>

                                <tr>
                                    <td><?= $j++ ?></td>
                                    <td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($user['roles'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-nowrap">
                                        <button type="button" class="btn btn-danger btn-sm delete" data-id="<?= (int) $user['id'] ?>" data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</button>
                                        <a href="edit.php?id=<?= (int) $user['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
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
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['users_delete_token'], ENT_QUOTES, 'UTF-8') ?>">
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
?>
