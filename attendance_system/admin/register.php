<?php
session_start();
require_once __DIR__ . '/core/models.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin = new Admin();
    $data = [
        'first_name' => trim($_POST['first_name']),
        'last_name'  => trim($_POST['last_name']),
        'username'   => trim($_POST['username']),
        'password'   => $_POST['password']
    ];

    if ($admin->register($data)) {
        header('Location: ../index.php?registered=1');
        exit();
    } else {
        $error = "Registration failed. Username may already exist.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background: url('https://cdn.housingjapan.com/wp-content/uploads/2025/02/04123634/IntSchoolTopHeroImage-1024x683.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            color: #333;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 240, 245, 0.6);
            z-index: 0;
        }

        .register-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .register-card {
            display: flex;
            width: 850px;
            max-width: 95%;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.6s ease-out;
        }

        .register-left {
            flex: 1;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-right {
            flex: 1;
            background: url('https://t4.ftcdn.net/jpg/04/05/11/13/360_F_405111328_FgtFFfqZsGHQMd3E7NtEV2YYAnGTyf03.jpg') center/cover no-repeat;
            background-position: 85% center;
        }

        h4 {
            font-size: 2rem;
            font-weight: 700;
            color: #3d5a80;
            margin-bottom: 1.2rem;
        }

        .btn-primary {
            background-color: #ff8fab;
            border: none;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-primary:hover {
            background-color: #ff6f91;
        }

        .form-label {
            font-weight: 500;
        }

        .back-link {
            color: #5daaf7;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
            color: #3b8ddb;
        }

        .alert-danger {
            background-color: #ffe5e8;
            color: #c94a57;
            border: none;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="register-wrapper">
        <div class="register-card">
            <!-- Left: Registration Form -->
            <div class="register-left">
                <h4>Admin Registration</h4>
                <p class="mb-3">Fill in your details to register</p>
                <?php if (!empty($error)) : ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" minlength="8" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
                <hr>
                <a href="../index.php" class="back-link">Back to Login</a>
            </div>

            <!-- Right: Image Panel -->
            <div class="register-right"></div>
        </div>
    </div>
</body>

</html>