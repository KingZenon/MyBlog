<?php 

    session_start();
    include "../../dbconnect.php";

    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        header("Location:index.php?error=notfound");
        exit;
    }

    $sql = "SELECT id, name, email, roles FROM users WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch();

    if (!$user) {
        header("Location:index.php?error=notfound");
        exit;
    }

    if (!isset($_SESSION['users_edit_token'])) {
        $_SESSION['users_edit_token'] = bin2hex(random_bytes(32));
    }

    $name = $user['name'];
    $email = $user['email'];
    $roles = $user['roles'];
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $roles = $_POST['roles'] ?? '';
        $token = $_POST['token'] ?? '';

        if (!is_string($token) || !hash_equals($_SESSION['users_edit_token'], $token)) {
            $error = 'Invalid form submission.';
        } elseif ($name == '' || $email == '') {
            $error = 'Name and email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Enter a valid email address.';
        } elseif ($roles != 'admin' && $roles != 'author') {
            $error = 'Choose a valid role.';
        } else {
            $sql = "SELECT id FROM users WHERE email = :email AND id <> :id LIMIT 1";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->fetch()) {
                $error = 'This email is already used by another user.';
            } else {
                if ($password == '') {
                    $sql = "UPDATE users SET name = :name, email = :email, roles = :roles WHERE id = :id";
                } else {
                    $sql = "UPDATE users SET name = :name, email = :email, password = :password, roles = :roles WHERE id = :id";
                }

                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':roles', $roles);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                if ($password != '') {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt->bindParam(':password', $passwordHash);
                }
                $stmt->execute();

                header("Location:index.php?updated=1");
                exit;
            }
        }
    }

    include '../layouts/nav_sidebar.php';
?>

    <div class="container-fluid px-4">
            
            <div class="mt-3">
                <h3 class="mt-4 d-inline">Users</h3>
                <a href="index.php" class="btn btn-danger float-end">Cancel</a>
            </div>

            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="index.php">Users</a></li>
                <li class="breadcrumb-item active">User Edit</li>
            </ol>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Edit User
                </div>
                <div class="card-body">
                    <?php if ($error != ''): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <form action="edit.php?id=<?= (int) $id ?>" method="post">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['users_edit_token'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">New Password (leave blank to keep the current password)</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <div class="mb-3">
                            <label for="roles" class="form-label">Role</label>
                            <select class="form-select" id="roles" name="roles" required>
                                <option value="author" <?= $roles == 'author' ? 'selected' : '' ?>>Author</option>
                                <option value="admin" <?= $roles == 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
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
