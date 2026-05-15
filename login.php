<?php
require_once 'config.php';

$error = "";

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Check if it's a @ua.edu.ph email
            if (strpos($user['email'], '@ua.edu.ph') !== false) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['fullname'];
                
                header('Location: index.php');
                exit;
            } else {
                $error = "Access denied. Only @ua.edu.ph emails are allowed.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UA-CIT CapstoneHub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-navy: #000080;
            --secondary-navy: #0000cd;
        }
        body {
            background-color: #f0f2f5;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .login-wrapper {
            display: flex;
            width: 900px;
            max-width: 95%;
            height: 600px;
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175);
            overflow: hidden;
        }
        .login-side-info {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--secondary-navy) 100%);
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        .login-side-info::before {
            content: '\f187';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            bottom: -20px;
            right: -20px;
            font-size: 15rem;
            opacity: 0.1;
            transform: rotate(-15deg);
        }
        .login-form-side {
            flex: 1;
            padding: 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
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
        .btn-login {
            background-color: var(--primary-navy);
            color: white;
            border-radius: 0.8rem;
            padding: 0.75rem;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
        }
        .btn-login:hover {
            background-color: #000066;
            transform: translateY(-2px);
            color: white;
        }
        @media (max-width: 768px) {
            .login-side-info {
                display: none;
            }
            .login-wrapper {
                width: 450px;
                height: auto;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <!-- Info Side -->
    <div class="login-side-info">
        <h2 class="display-5 fw-bold mb-4">UA-CIT <span class="text-info">CapstoneHub</span></h2>
        <p class="lead opacity-75 mb-4">Empowering the next generation of IT professionals through centralized project archiving.</p>
        <div class="mt-4">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-check-circle me-3 text-info"></i>
                <span>Secure Repository</span>
            </div>
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-check-circle me-3 text-info"></i>
                <span>Exclusive to @ua.edu.ph</span>
            </div>
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 text-info"></i>
                <span>Centralized Access</span>
            </div>
        </div>
    </div>

    <!-- Form Side -->
    <div class="login-form-side">
        <div class="text-center mb-4 d-md-none">
            <h3 class="fw-bold text-primary">UA-CIT CapstoneHub</h3>
        </div>
        
        <h4 class="fw-bold mb-1">Welcome Back!</h4>
        <p class="text-muted mb-4">Please sign in to your account</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small mb-4">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">University Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="yourname@ua.edu.ph" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-login w-100 mb-3">
                Sign In <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="small text-muted mb-1">Don't have an account?</p>
            <a href="register.php" class="text-primary fw-bold text-decoration-none">Create University Account</a>
        </div>
    </div>
</div>

</body>
</html>
