<?php
session_start();
require_once 'models.php';

$action = $_POST['action'] ?? null;

switch ($action) {
    case 'login':
        $admin = new Admin();
        $loggedAdmin = $admin->login($_POST['username'], $_POST['password']);
        if ($loggedAdmin) {
            $_SESSION['admin_id'] = $loggedAdmin['id'];
            $_SESSION['admin_name'] = $loggedAdmin['first_name'] . ' ' . $loggedAdmin['last_name'];
            header("Location: ../dashboard.php");
            exit();
        } else {
            header("Location: ../../index.php?error=invalid");
            exit();
        }
        break;

    case 'register':
        $admin = new Admin();
        if ($_POST['password'] === $_POST['confirm_password']) {
            $data = [
                'first_name' => $_POST['first_name'],
                'last_name'  => $_POST['last_name'],
                'username'   => $_POST['username'],
                'password'   => $_POST['password']
            ];
            if ($admin->register($data)) {
                header("Location: ../../index.php?success=registered");
                exit();
            } else {
                header("Location: ../register.php?error=username_exists");
                exit();
            }
        } else {
            header("Location: ../register.php?error=password_mismatch");
            exit();
        }
        break;

    case 'add_course':
        if (!isset($_SESSION['admin_id'])) {
            header("Location: ../../index.php");
            exit();
        }
        $course = new Course();
        if ($course->add($_POST['course_name'])) {
            header("Location: ../courses.php?success=added");
            exit();
        } else {
            header("Location: ../courses.php?error=failed");
            exit();
        }
        break;

    case 'delete_course':
        if (!isset($_SESSION['admin_id'])) {
            header("Location: ../../index.php");
            exit();
        }
        $course = new Course();
        if ($course->delete($_POST['course_id'])) {
            header("Location: ../courses.php?success=deleted");
            exit();
        } else {
            header("Location: ../courses.php?error=failed");
            exit();
        }
        break;

    default:
        header("Location: ../../index.php");
        exit();
}

exit;
