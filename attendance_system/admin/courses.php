<?php
session_start();
require_once __DIR__ . '/core/models.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin' || !isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

$adminDisplay = $_SESSION['admin_username'] ?? $_SESSION['admin_name'] ?? 'Admin';

$course = new Course();
$courses = $course->getAll();

// Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    $courseName = trim($_POST['course_name']);
    if (!empty($courseName)) {
        $course->add($courseName);
        header("Location: courses.php");
        exit();
    }
}

// Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_course'])) {
    $courseId = intval($_POST['course_id']);
    $newName  = trim($_POST['new_course_name']);
    if (!empty($newName)) {
        $course->update($courseId, $newName);
        header("Location: courses.php");
        exit();
    }
}

// Delete
if (isset($_GET['delete'])) {
    $course->delete(intval($_GET['delete']));
    header("Location: courses.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Courses</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f8f2;
            color: #333;
            font-size: 1.15rem;
        }

        .sidebar {
            width: 320px;
            background-color: #1a237e;
            color: #fff;
            height: 100vh;
            padding: 32px;
            position: fixed;
            font-size: 1.2rem;
        }

        .sidebar h4 {
            margin: 0;
            font-weight: bold;
            font-size: 1.8rem;
        }

        .sidebar p {
            margin: 0 0 10px 0;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            color: #cfd8dc;
            text-decoration: none;
            padding: 18px 16px;
            border-radius: 8px;
            margin: 12px 0;
            transition: background 0.3s;
            font-size: 1.25rem;
        }

        .sidebar nav a:hover {
            background: #0d47a1;
            color: #fff;
        }

        .main-content {
            margin-left: 320px;
            padding: 40px;
            font-size: 1.2rem;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .header {
            font-size: 3rem;
            font-weight: bold;
            color: #1a237e;
        }

        .logout-top {
            font-size: 1.2rem;
            color: #1a237e;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-top:hover {
            text-decoration: underline;
            color: #0d47a1;
        }

        .card-custom {
            background: #fff;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid #000;
        }

        table {
            font-size: 1rem;
        }

        table thead {
            background-color: #f7b2b7;
            color: #000;
        }

        .btn-add {
            background-color: #1a237e;
            color: #fff;
            border: none;
            font-weight: bold;
            border-radius: 6px;
        }

        .btn-add:hover {
            background-color: #0d47a1;
        }

        .btn-edit {
            background-color: #ff8fab;
            color: #fff;
            border: none;
            font-weight: bold;
            border-radius: 6px;
        }

        .btn-edit:hover {
            background-color: #ff6f91;
        }

        .btn-delete {
            background-color: #64b5f6;
            color: #fff;
            border: none;
            font-weight: bold;
            border-radius: 6px;
        }

        .btn-delete:hover {
            background-color: #42a5f5;
        }

        .btn-sm {
            padding: 4px 12px;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="sidebar">

        <div class="d-flex align-items-center mb-3">
            <img src="../img/3.png" alt="Logo"
                style="width:60px; height:60px; object-fit:contain; margin-right:12px;">
            <div style="line-height:1.2;">
                <h4 class="m-0 fw-bold"><?= htmlspecialchars($_SESSION['admin_name']); ?></h4>
                <small style="font-size:0.95rem; color:#cfd8dc;">admin account</small>
            </div>
        </div>

        <hr>
        <nav>
            <a href="dashboard.php">
                <img src="../img/2.png" alt="Dashboard Icon"
                    style="width:30px; height:30px; object-fit:contain; margin-right:10px;">
                Dashboard
            </a>
            <a href="courses.php">
                <img src="../img/2.png" alt="Courses Icon"
                    style="width:30px; height:30px; object-fit:contain; margin-right:10px;">
                Manage Courses
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <div class="header">Manage Courses</div>
            <a href="logout.php" class="logout-top">Logout</a>
        </div>

        <div class="card-custom">
            <form method="POST" class="row g-2 mb-3 align-items-end">
                <div class="col-md-9">
                    <label class="form-label mb-1 fw-bold">New Course</label>
                    <input type="text" name="course_name" class="form-control form-control-sm"
                        placeholder="Enter course name" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="add_course" class="btn btn-add w-100 btn-sm mt-4">Add</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm align-middle">
                    <thead>
                        <tr>
                            <th style="width:90px;">ID</th>
                            <th>Course Name</th>
                            <th style="width:200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($courses)): ?>
                            <?php foreach ($courses as $c): ?>
                                <tr>
                                    <td><?= (int)$c['id'] ?></td>
                                    <td><?= htmlspecialchars($c['course_name']) ?></td>
                                    <td>
                                        <button class="btn btn-edit btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal<?= (int)$c['id'] ?>">Edit</button>
                                        <a href="?delete=<?= (int)$c['id'] ?>"
                                            class="btn btn-delete btn-sm"
                                            onclick="return confirm('Delete this course?')">Delete</a>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal<?= (int)$c['id'] ?>" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Course</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="course_id"
                                                        value="<?= (int)$c['id'] ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">Course Name</label>
                                                        <input type="text" name="new_course_name"
                                                            class="form-control form-control-sm"
                                                            value="<?= htmlspecialchars($c['course_name']) ?>" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" name="edit_course"
                                                        class="btn btn-edit btn-sm">Save</button>
                                                    <button type="button" class="btn btn-delete btn-sm"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">No courses yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>