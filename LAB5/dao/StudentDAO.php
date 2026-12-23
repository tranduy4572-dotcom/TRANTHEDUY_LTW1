<?php
require_once __DIR__ ."/../models/Student.php";
require_once __DIR__ ."/../config/database.php";

class StudentDAO
{
    private mysqli $conn;
    public function __construct(){
        $database = new Database();
        $this->conn = $database-> GetConnection();
    }

    public function getALL(){
        $spl = "SELECT * FROM students ORDER BY id DESC";
        $result = $this->conn->query($spl);
        $Students =[];
        while ($row = $result->fetch_assoc()){
            $Student = new Student( 
                $row["studentcode"],
                $row["fullname"],
                $row["phone"],
                $row["gender"],
        );
        $Student->id = $row["id"];
        $Student->createdAt = $row["created_at"];
        $Students[] = $Student;
        }
        return $Students;
    }
    public function getByID($id){
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        if(!$row){
            return null;
        }
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"],
        );
        $student->id = $row["id"];
        $student->createdAt = $row["created_at"];
        return $student;
    }
    public function insert(Student $student){
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender, created_at) VALUES (?, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", 
        $student->studentCode, 
        $student->fullName,
        $student->phone,
        $student->gender
        );
        return $stmt->execute();
    }

    
    
}
?>
