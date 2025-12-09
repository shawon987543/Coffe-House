<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                redirect('admin/dashboard.php');
            } else {
                redirect('index.php');
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

require_once 'includes/header.php';
?>

<div class="row d-flex justify-content-center align-items-center h-100 mt-5">
    <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
            <div class="card-body p-5 text-center">

                <h3 class="mb-5">Login</h3>

                <?php displayFlash(); ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-outline mb-4">
                        <input type="email" id="typeEmailX" name="email" class="form-control form-control-lg"
                            required />
                        <label class="form-label" for="typeEmailX">Email</label>
                    </div>

                    <div class="form-outline mb-4">
                        <input type="password" id="typePasswordX" name="password" class="form-control form-control-lg"
                            required />
                        <label class="form-label" for="typePasswordX">Password</label>
                    </div>

                    <button class="btn btn-primary btn-lg btn-block" type="submit">Login</button>

                    <hr class="my-4">

                    <p class="mb-0">Don't have an account? <a href="register.php" class="text-primary fw-bold">Sign
                            Up</a></p>

                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>