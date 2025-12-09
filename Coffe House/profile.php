<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $password = $_POST['password'];

    if (!empty($name)) {
        $sql = "UPDATE users SET name = ?";
        $params = [$name];

        if (!empty($password)) {
            $sql .= ", password = ?";
            $params[] = password_hash($password, PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id = ?";
        $params[] = $user_id;

        $stmt = $pdo->prepare($sql);
        if ($stmt->execute($params)) {
            $_SESSION['user_name'] = $name; // Update session
            $message = '<div class="alert alert-success">Profile updated successfully.</div>';
        } else {
            $message = '<div class="alert alert-danger">Update failed.</div>';
        }
    }
}

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

require_once 'includes/header.php';
?>

<div class="row d-flex justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Edit Profile</h4>
            </div>
            <div class="card-body">
                <?php echo $message; ?>

                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>"
                            disabled />
                        <small class="text-muted">Email cannot be changed.</small>
                    </div>

                    <div class="form-outline mb-4">
                        <input type="text" id="formName" name="name" class="form-control"
                            value="<?php echo htmlspecialchars($user['name']); ?>" required />
                        <label class="form-label" for="formName">Full Name</label>
                    </div>

                    <div class="form-outline mb-4">
                        <input type="password" id="formPass" name="password" class="form-control" />
                        <label class="form-label" for="formPass">New Password (leave blank to keep current)</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>