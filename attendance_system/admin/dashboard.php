<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin' || !isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once __DIR__ . '/core/models.php';

$courseModel = new Course();
$courses = $courseModel->getAll();
$attendance = new Attendance();
$data = [];
if (isset($_GET['course']) && isset($_GET['year_level'])) {
    $data = $attendance->getByCourseAndYear($_GET['course'], $_GET['year_level']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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
            font-size: 3.5rem;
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

        .dashboard-grid {
            display: grid;
            grid-template-columns: 4fr 1fr;
            gap: 24px;
        }

        .card-custom {
            background: #fff;
            border-radius: 10px;
            padding: 26px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            font-size: 1.2rem;
        }

        .print-btn {
            background-color: #ff8fab;
            color: #fff;
            border: none;
            padding: 18px;
            font-weight: bold;
            border-radius: 10px;
            width: 100%;
            margin-bottom: 20px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .print-btn:hover {
            background-color: #ff6f91;
        }

        .date-card {
            background: #1a237e;
            color: #fff;
            text-align: center;
            padding: 30px 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 1.4rem;
        }

        .date-card h1 {
            font-size: 4rem;
            margin: 0;
        }

        .date-card h6 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .class-hours {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        table {
            font-size: 1.15rem;
        }

        table thead {
            background-color: #f7b2b7;
            color: #000;
        }

        /* new */

        .card-custom {
            background: #fff;
            border-radius: 10px;
            padding: 26px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            font-size: 1.2rem;
            border: 1px solid #000;
        }

        .date-card {
            background: #1a237e;
            color: #fff;
            text-align: center;
            padding: 30px 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 1.4rem;
            border: 1px solid #000;
        }

        .class-hours {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            border: 1px solid #000;
        }

        .time-btn {
            background-color: #ff8fab;
            color: #fff;
            border: 1px solid #000;
            padding: 20px;
            font-weight: bold;
            border-radius: 10px;
            width: 100%;
            margin-bottom: 20px;
            cursor: pointer;
            font-size: 1.3rem;
        }

        .time-btn:hover {
            background-color: #ff6f91;
        }

        .print-btn {
            background-color: #ff8fab;
            color: #fff;
            border: 1px solid #000;
            padding: 18px;
            font-weight: bold;
            border-radius: 10px;
            width: 100%;
            margin-bottom: 20px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .print-btn:hover {
            background-color: #ff6f91;
        }
    </style>
</head>

<body>
    <div class="sidebar">


        <div class="d-flex align-items-center mb-3">
            <img src="../img/3.png" alt="Logo"
                style="width:60px; height:60px; object-fit:contain; margin-right:12px;">
            <div style="line-height:1.2;">
                <h4 class="m-0"><?= htmlspecialchars($_SESSION['admin_name']); ?></h4>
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
                <img src="../img/2.png" alt="Dashboard Icon"
                    style="width:30px; height:30px; object-fit:contain; margin-right:10px;">Manage Courses
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <div class="header">Dashboard</div>
            <a href="logout.php" class="logout-top">Logout</a>
        </div>

        <div class="dashboard-grid">
            <!-- Attendance History Section -->
            <div class="card-custom">
                <h5><b>View Attendance History</b></h5>
                <form class="row g-2 mb-3 align-items-end" method="get" action="">
                    <div class="col-md-5">
                        <label class="form-label mb-1">Course</label>
                        <select class="form-select form-select-sm" name="course" required>
                            <option value="">-- Select Course --</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= htmlspecialchars($c['course_name']); ?>"
                                    <?= (isset($_GET['course']) && $_GET['course'] == $c['course_name']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['course_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label mb-1">Year Level</label>
                        <select class="form-select form-select-sm" name="year_level" required>
                            <option value="1" <?= (isset($_GET['year_level']) && $_GET['year_level'] == 1) ? 'selected' : '' ?>>1st Year</option>
                            <option value="2" <?= (isset($_GET['year_level']) && $_GET['year_level'] == 2) ? 'selected' : '' ?>>2nd Year</option>
                            <option value="3" <?= (isset($_GET['year_level']) && $_GET['year_level'] == 3) ? 'selected' : '' ?>>3rd Year</option>
                            <option value="4" <?= (isset($_GET['year_level']) && $_GET['year_level'] == 4) ? 'selected' : '' ?>>4th Year</option>
                        </select>
                    </div>
                    <div class="col-md-3 text-end">
                        <button type="submit" class="btn btn-dark btn-sm w-100">Filter</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time In</th>
                                <th>Status</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Year Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($data)): ?>
                                <?php foreach ($data as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['date']); ?></td>
                                        <td><?= htmlspecialchars($row['time_in']); ?></td>
                                        <td><?= htmlspecialchars($row['status']); ?></td>
                                        <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                        <td><?= htmlspecialchars($row['course']); ?></td>
                                        <td><?= htmlspecialchars($row['year_level']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No records yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right Side Widgets -->
            <div>
                <button class="print-btn" onclick="printHistory()">PRINT HISTORY</button>

                <div class="date-card">
                    <h6><?= strtoupper(date("M")); ?></h6>
                    <h1><?= date("j"); ?></h1>
                </div>
                <div class="class-hours">
                    <h6>Class Hours</h6>
                    <p><b>Monday to Friday</b></p>
                    <p>8:00 AM TO 3:00 PM</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function printHistory() {
            const table = document.querySelector(".card-custom .table").outerHTML;
            const printFrame = document.createElement("iframe");
            printFrame.style.position = "absolute";
            printFrame.style.width = "0";
            printFrame.style.height = "0";
            printFrame.style.border = "0";
            document.body.appendChild(printFrame);

            const doc = printFrame.contentWindow.document;
            doc.open();
            doc.write(`
                <html>
                <head>
                    <title>Attendance History</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        h2 { text-align: center; margin-bottom: 20px; }
                        table { width: 100%; border-collapse: collapse; font-size: 14px; }
                        table, th, td { border: 1px solid #333; }
                        th, td { padding: 8px; text-align: center; }
                        th { background-color: #f7b2b7; }
                    </style>
                </head>
                <body>
                    <h2>Attendance History</h2>
                    ${table}
                </body>
                </html>
            `);
            doc.close();


            printFrame.contentWindow.focus();
            printFrame.contentWindow.print();


            setTimeout(() => document.body.removeChild(printFrame), 1000);
        }
    </script>

</body>

</html>