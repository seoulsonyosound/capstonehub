<?php
require_once 'config.php';

$error = "";
$success = "";

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strpos($email, '@ua.edu.ph') === false) {
        $error = "Only @ua.edu.ph emails are allowed.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered.";
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$fullname, $email, $hashed_password])) {
                $success = "Account created successfully! You can now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - UA-CIT CapstoneHub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-navy: #000080;
            --accent-blue: #007bff;
        }
        body {
            background: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .register-container {
            width: 100%;
            max-width: 550px;
            padding: 15px;
        }
        .register-card {
            background: white;
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .register-header {
            background-color: var(--primary-navy);
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
        }
        .register-header i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #5bc0de;
        }
        .register-body {
            padding: 2.5rem 3rem;
        }
        .form-label {
            font-weight: 600;
            color: #444;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .form-control {
            border-radius: 0.8rem;
            padding: 0.75rem 1rem;
            border: 1px solid #ced4da;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: var(--primary-navy);
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 128, 0.1);
        }
        .btn-register {
            background-color: var(--primary-navy);
            color: white;
            border: none;
            border-radius: 0.8rem;
            padding: 0.75rem;
            font-weight: 600;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s;
        }
        .btn-register:hover {
            background-color: #000066;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,128,0.2);
            color: white;
        }
        .login-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.9rem;
            color: #666;
        }
        .login-link a {
            color: var(--primary-navy);
            font-weight: 700;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-card">
        <!-- Visual Header -->
        <div class="register-header">
            <i class="fas fa-user-circle"></i>
            <h2 class="fw-bold m-0">Create Your Account</h2>
            <p class="small opacity-75 mt-2 mb-0">Join the UA-CIT Capstone Community</p>
        </div>

        <div class="register-body">
            <?php if ($error): ?>
                <div class="alert alert-danger border-0 rounded-3 mb-4 shadow-sm">
                    <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success border-0 rounded-3 mb-4 shadow-sm">
                    <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="fullname" class="form-control" placeholder="e.g. Juan Dela Cruz" value="<?php echo isset($fullname) ? htmlspecialchars($fullname) : ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">University Email</label>
                    <input type="email" name="email" class="form-control" placeholder="yourname@ua.edu.ph" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-register">
                    Register Now
                </button>
            </form>

            <div class="login-link">
                Already have an account? <a href="login.php">Sign In Here</a>
                <div class="mt-3">
                    <a href="login.php" class="text-muted small fw-normal">← Return to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
