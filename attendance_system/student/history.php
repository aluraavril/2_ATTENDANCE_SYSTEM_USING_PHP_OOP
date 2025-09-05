<!-- <?php
        session_start();
        if (!isset($_SESSION['student_id'])) {
            header("Location: index.php");
            exit;
        }

        require_once 'core/models.php';
        $attendance = new Attendance();
        $history = $attendance->getHistory($_SESSION['student_id']);
        ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Attendance History</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px 12px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: blue;
        }
    </style>
</head>

<body>
    <h2>Your Attendance History</h2>
    <table>
        <tr>
            <th>Date</th>
            <th>Time In</th>
            <th>Status</th>
        </tr>
        <?php if (!empty($history)): ?>
            <?php foreach ($history as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                    <td><?php echo !empty($row['time_in']) ? htmlspecialchars($row['time_in']) : '-'; ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">No attendance records found.</td>
            </tr>
        <?php endif; ?>
    </table>
    <a href="dashboard.php">Back</a>
</body>

</html> -->