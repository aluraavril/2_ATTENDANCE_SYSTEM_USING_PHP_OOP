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

class Admin extends BaseModel
{
    public function login($username, $password)
    {
        $stmt = $this->db->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        return false;
    }

    public function register($data)
    {
        // Check if username exists
        $stmt = $this->db->prepare("SELECT id FROM admins WHERE username = ?");
        $stmt->execute([$data['username']]);
        if ($stmt->rowCount() > 0) {
            return false;
        }
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

        $stmt = $this->db->prepare("
            INSERT INTO admins (first_name, last_name, username, password)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['username'],
            $hashedPassword
        ]);
    }
}

class Course extends BaseModel
{
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM courses ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }


    public function add($name)
    {
        $stmt = $this->db->prepare("INSERT INTO courses (course_name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public function update($id, $name)
    {
        $stmt = $this->db->prepare("UPDATE courses SET course_name = ? WHERE id = ?");
        return $stmt->execute([$name, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM courses WHERE id = ?");
        return $stmt->execute([$id]);
    }
}


class Attendance extends BaseModel
{
    public function getByCourseAndYear($course, $year)
    {
        $stmt = $this->db->prepare("
            SELECT a.date, a.time_in, a.status, s.first_name, s.last_name, s.course, s.year_level
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            WHERE s.course = ? AND s.year_level = ?
            ORDER BY a.date DESC
        ");
        $stmt->execute([$course, $year]);
        return $stmt->fetchAll();
    }
}
