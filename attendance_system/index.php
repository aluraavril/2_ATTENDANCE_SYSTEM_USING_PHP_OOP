<?php
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    } elseif ($_SESSION['role'] === 'student') {
        header("Location: student/dashboard.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];


    require_once "$role/core/dbconfig.php";
    require_once "$role/core/models.php";


    if ($role === 'student') {
        $auth = new User();
    } elseif ($role === 'admin') {
        $auth = new Admin();
    } else {
        die("Invalid role selected.");
    }

    $loggedInUser = $auth->login($username, $password);

    if ($loggedInUser) {
        // Set session based on role
        if ($role === 'student') {
            $_SESSION['student_id'] = $loggedInUser['id'];
            $_SESSION['student_name'] = $loggedInUser['first_name'] . ' ' . $loggedInUser['last_name'];
        } elseif ($role === 'admin') {
            $_SESSION['admin_id'] = $loggedInUser['id'];
            $_SESSION['admin_name'] = $loggedInUser['first_name'] . ' ' . $loggedInUser['last_name'];
        }

        $_SESSION['role'] = $role;

        // Redirect to the respective dashboard
        header("Location: $role/dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Attendance System Login</title>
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

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .login-card {
            display: flex;
            width: 850px;
            max-width: 95%;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.6s ease-out;
        }

        .login-left {
            flex: 1;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right {
            flex: 1;
            background: url('https://i.pinimg.com/736x/b4/ea/1c/b4ea1c74e5d47fc98e1a4d459231e737.jpg') center/cover no-repeat;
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

        .register-links a {
            color: #5daaf7;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .register-links a:hover {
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
    <div class="login-wrapper">
        <div class="login-card">
            <!-- Left: Login Form -->
            <div class="login-left">
                <h4>Login</h4>
                <p class="mb-3">Welcome! Please enter your details</p>
                <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="student">Student</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <hr>
                <div class="d-flex justify-content-between register-links">
                    <a href="student/register.php">Register Student</a>
                    <a href="admin/register.php">Register Admin</a>
                </div>
            </div>

            <!-- Right: Image Panel -->
            <div class="login-right"></div>
        </div>
    </div>
</body>

</html>