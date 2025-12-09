<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email is already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                if ($stmt->execute([$name, $email, $hashed_password])) {
                    setFlash('success', 'Registration successful! Please login.');
                    redirect('login.php');
                } else {
                    $error = "Something went wrong.";
                }
            } catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="row d-flex justify-content-center align-items-center h-100 mt-5">
    <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
            <div class="card-body p-5 text-center">

                <h3 class="mb-5">Sign Up</h3>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-outline mb-4">
                        <input type="text" id="typeName" name="name" class="form-control form-control-lg" required />
                        <label class="form-label" for="typeName">Full Name</label>
                    </div>

                    <div class="form-outline mb-4">
                        <input type="email" id="typeEmail" name="email" class="form-control form-control-lg" required />
                        <label class="form-label" for="typeEmail">Email</label>
                    </div>

                    <div class="form-outline mb-4">
                        <input type="password" id="typePassword" name="password" class="form-control form-control-lg"
                            required />
                        <label class="form-label" for="typePassword">Password</label>
                    </div>

                    <div class="form-outline mb-4">
                        <input type="password" id="typeConfirmPassword" name="confirm_password"
                            class="form-control form-control-lg" required />
                        <label class="form-label" for="typeConfirmPassword">Confirm Password</label>
                    </div>

                    <button class="btn btn-primary btn-lg btn-block" type="submit">Register</button>

                    <hr class="my-4">

                    <p class="mb-0">Already have an account? <a href="login.php" class="text-primary fw-bold">Login</a>
                    </p>

                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>