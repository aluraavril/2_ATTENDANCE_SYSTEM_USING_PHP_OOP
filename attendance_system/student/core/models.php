<?php
require_once 'dbconfig.php';

class BaseModel
{
    protected $db;

    public function __construct()
    {
        $this->db = (new Database())->connect();
    }
}

class User extends BaseModel
{
    public function register($data)
    {
        $check = $this->db->prepare("SELECT COUNT(*) FROM students WHERE username = ?");
        $check->execute([$data['username']]);
        if ($check->fetchColumn() > 0) {
            return 'username_exists';
        }

        // Insert new student
        $stmt = $this->db->prepare("INSERT INTO students (first_name, last_name, username, password, course, year_level)
                                    VALUES (?, ?, ?, ?, ?, ?)");
        $hashed = password_hash($data['password'], PASSWORD_BCRYPT);
        return $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['username'],
            $hashed,
            $data['course'],
            $data['year_level']
        ]);
    }

    public function login($username, $password)
    {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}

class Attendance extends BaseModel
{
    public function markAttendance($studentId, $date, $timeIn, $status)
    {
        $stmt = $this->db->prepare("INSERT INTO attendance (student_id, date, time_in, status)
                                    VALUES (?, ?, ?, ?)");
        return $stmt->execute([$studentId, $date, $timeIn, $status]);
    }

    public function getTodayAttendance($studentId, $date)
    {
        $stmt = $this->db->prepare("SELECT * FROM attendance WHERE student_id = ? AND date = ?");
        $stmt->execute([$studentId, $date]);
        return $stmt->fetch();
    }

    public function getHistory($studentId)
    {
        $stmt = $this->db->prepare("SELECT * FROM attendance WHERE student_id = ? ORDER BY date DESC");
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    public function markAbsentIfNoTimeIn($studentId, $date)
    {
        // Check if attendance already exists for today
        $stmt = $this->db->prepare("SELECT id FROM attendance WHERE student_id = ? AND date = ?");
        $stmt->execute([$studentId, $date]);
        if ($stmt->fetch()) {
            return false;
        }

        $stmt = $this->db->prepare("INSERT INTO attendance (student_id, date, time_in, status)
                                    VALUES (?, ?, NULL, 'Absent')");
        return $stmt->execute([$studentId, $date]);
    }
}

class Course extends BaseModel
{
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM courses ORDER BY course_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
