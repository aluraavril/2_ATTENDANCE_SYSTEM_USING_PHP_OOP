<?php
session_start();
require_once 'models.php';

$action = $_POST['action'] ?? null;

switch ($action) {
    case 'register':
        $user = new User();
        if ($_POST['password'] === $_POST['confirm_password']) {
            if ($user->register($_POST)) {
                header("Location: ../../index.php?success=registered");
                exit();
            } else {
                header("Location: ../register.php?error=failed");
                exit();
            }
        } else {
            header("Location: ../register.php?error=password_mismatch");
            exit();
        }
        break;

    case 'login':
        $user = new User();
        $loggedUser = $user->login($_POST['username'], $_POST['password']);
        if ($loggedUser) {
            $_SESSION['student_id'] = $loggedUser['id'];
            $_SESSION['student_name'] = $loggedUser['first_name'] . ' ' . $loggedUser['last_name'];
            $_SESSION['course'] = $loggedUser['course'];
            $_SESSION['year_level'] = $loggedUser['year_level'];

            header("Location: ../dashboard.php");
            exit();
        } else {
            header("Location: ../../index.php?error=invalid");
            exit();
        }
        break;

    case 'mark_attendance':
        if (!isset($_SESSION['student_id'])) {
            header("Location: ../../index.php");
            exit();
        }

        $attendance = new Attendance();

        date_default_timezone_set('Asia/Manila');
        $studentId   = $_SESSION['student_id'];
        $date        = date("Y-m-d");
        $timeNow     = date("H:i:s");
        $classStart  = strtotime("08:00:00");
        $classEnd    = strtotime("15:00:00");
        $currentTime = strtotime($timeNow);

        // If it's already past 3PM, block time in
        if ($currentTime > $classEnd) {
            header("Location: ../dashboard.php?error=after_hours");
            exit();
        }

        // Check if already timed in for today
        $check = $attendance->getTodayAttendance($studentId, $date);
        if ($check) {
            header("Location: ../dashboard.php?error=already_marked");
            exit();
        }

        // Determine status
        if ($currentTime <= $classStart) {
            $status = "Present";
        } elseif ($currentTime > $classStart && $currentTime <= $classEnd) {
            $status = "Late";
        } else {
            $status = "Absent";
        }

        if ($attendance->markAttendance($studentId, $date, $timeNow, $status)) {
            header("Location: ../dashboard.php?success=$status");
            exit();
        } else {
            header("Location: ../dashboard.php?error=failed");
            exit();
        }
        break;

    default:
        header("Location: ../../index.php");
        exit();
}

exit;
