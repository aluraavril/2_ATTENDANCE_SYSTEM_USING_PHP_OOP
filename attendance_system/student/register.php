<?php
session_start();

require_once 'core/models.php';
$userModel = new User();
$courseModel = new Course();
$courses = $courseModel->getAll();


// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $data = [
        'first_name' => trim($_POST['first_name']),
        'last_name' => trim($_POST['last_name']),
        'username' => trim($_POST['username']),
        'password' => $_POST['password'],
        'course' => trim($_POST['course']),
        'year_level' => $_POST['year_level']
    ];

    $result = $userModel->register($data);

    if ($result === 'username_exists') {
        $message = '<div class="alert alert-danger">Username already exists. Please choose another.</div>';
    } elseif ($result) {
        $message = '<div class="alert alert-success">Registration successful! <a href="../index.php">Click here to login</a></div>';
    } else {
        $message = '<div class="alert alert-danger">Registration failed. Please try again.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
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
            width: 1000px;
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
            background: url('https://cdn.gaijinpot.com/app/uploads/sites/4/2013/11/How-To-Get-An-English-Teaching-Job-In-Japan.jpg') center/cover no-repeat;
            background-position: 20% center;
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
            <div class="register-left">
                <h4>Student Registration</h4>
                <p class="mb-3">Fill in your details to register</p>

                <?php if (!empty($message)) echo $message; ?>

                <form method="post" action="">
                    <input type="hidden" name="action" value="register">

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
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Course</label>
                        <select name="course" class="form-select" required>
                            <option value="" disabled selected>Select Course</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= htmlspecialchars($c['course_name']); ?>">
                                    <?= htmlspecialchars($c['course_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Year Level</label>
                        <select name="year_level" class="form-select" required>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
                <hr>
                <a href="../index.php" class="back-link">Back to Login</a>
            </div>
            <div class="register-right"></div>
        </div>
    </div>
</body>

</html>