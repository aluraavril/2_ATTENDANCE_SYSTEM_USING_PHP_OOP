<!-- <?php
        // session_start();
        // if (!isset($_SESSION['admin_id'])) {
        //     header("Location: index.php");
        //     exit;
        // }
        // require_once 'core/models.php';
        // $attendance = new Attendance();
        // $data = [];
        // if (isset($_GET['course']) && isset($_GET['year_level'])) {
        //     $data = $attendance->getByCourseAndYear($_GET['course'], $_GET['year_level']);
        // }
        ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Attendance</title>
</head>

<body>
    <h2>View Attendance by Course & Year Level</h2>

    <form method="get" action="">
        <label>Course:</label>
        <input type="text" name="course" required>
        <label>Year Level:</label>
        <select name="year_level" required>
            <option value="1">1st Year</option>
            <option value="2">2nd Year</option>
            <option value="3">3rd Year</option>
            <option value="4">4th Year</option>
        </select>
        <button type="submit">Filter</button>
    </form>

    <?php if (!empty($data)): ?>
        <table border="1" cellpadding="5" style="margin-top:15px;">
            <tr>
                <th>Date</th>
                <th>Time In</th>
                <th>Status</th>
                <th>Student Name</th>
                <th>Course</th>
                <th>Year Level</th>
            </tr>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['time_in']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                    <td><?php echo $row['course']; ?></td>
                    <td><?php echo $row['year_level']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <a href="dashboard.php">Back</a>
</body>

</html> -->