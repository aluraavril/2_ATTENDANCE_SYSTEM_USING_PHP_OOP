<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit;
}

require_once 'core/models.php';
date_default_timezone_set('Asia/Manila');

$attendance = new Attendance();
$date = date("Y-m-d");

if (strtotime(date("H:i:s")) > strtotime("15:00:00")) {
    $attendance->markAbsentIfNoTimeIn($_SESSION['student_id'], $date);
}

$history = $attendance->getHistory($_SESSION['student_id'], 10);

$fixedDate = strtotime('2025-09-05');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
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

        .time-btn {
            background-color: #ff8fab;
            color: #fff;
            border: none;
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

        table {
            font-size: 1.15rem;
        }

        table thead {
            background-color: #f7b2b7;
            color: #000;
            font-size: 1.2rem;
        }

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
                <h4 class="m-0"><?= htmlspecialchars($_SESSION['student_name']); ?></h4>
                <small style="font-size:0.95rem; color:#cfd8dc;">student account</small>
            </div>
        </div>


        <hr>
        <nav>
            <a href="dashboard.php">
                <img src="../img/2.png" alt="Dashboard Icon"
                    style="width:30px; height:30px; object-fit:contain; margin-right:10px;">
                Dashboard
            </a>

            <a href="#" onclick="printHistory()">
                <img src="../img/1.png" alt="Print Icon"
                    style="width:30px; height:30px; object-fit:contain; margin-right:10px;">
                Print History
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <div class="header">Dashboard</div>
            <a href="../logout.php" class="logout-top">Logout</a>
        </div>

        <!-- Display success/error messages -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Attendance marked as <b><?= htmlspecialchars($_GET['success']); ?></b>!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] === 'after_hours'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Cannot time in. It’s already past 3:00 PM. You are marked absent.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif ($_GET['error'] === 'already_marked'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    You already timed in today.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php else: ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Failed to mark attendance.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>


        <div class="dashboard-grid">
            <!-- Attendance History -->
            <div class="card-custom">
                <h5><b>Attendance History</b></h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time In</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($history)): ?>
                                <?php foreach ($history as $record): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($record['date']); ?></td>
                                        <td><?= $record['time_in'] ?: '-'; ?></td>
                                        <td><?= htmlspecialchars($record['status']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center">No records yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Time In + Date + Class Hours -->
            <div>
                <form method="post" action="core/handleforms.php">
                    <input type="hidden" name="action" value="mark_attendance">
                    <button class="time-btn" type="submit">TIME IN</button>
                </form>
                <div class="date-card">
                    <h6><?= strtoupper(date("M", $fixedDate)); ?></h6>
                    <h1><?= date("j", $fixedDate); ?></h1>
                </div>
                <div class="card-custom text-center">
                    <h6>Class Hours</h6>
                    <p><b>Monday to Friday</b></p>
                    <p>8:00 AM TO 3:00 PM</p>
                </div>
            </div>
        </div>
    </div>


    <script>
        function printHistory() {
            // Kunin yung table HTML
            const historyTable = document.querySelector(".card-custom .table").outerHTML;
            const printWindow = window.open("", "", "width=900,height=700");
            printWindow.document.write(`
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
            ${historyTable}
        </body>
        </html>
    `);
            printWindow.document.close();
            printWindow.print();
        }
    </script>

</body>


<!-- Bootstrap JS for dismissible alerts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</html>