<?php
require_once __DIR__ ."/../config/database.php";
require_once __DIR__ ."/../models/Student.php";

class StudentDAO
{
    private mysqli $conn;
    public function __construct(){
        $database = new Database();
        $this->conn = $database->Getconnect();
    }

    public function getALL(){
        $spl = "SELECT * FROM students ORDER BY id DESC";
        $result = $this->conn->query($spl);
        $Students =[];
        while ($row = $result->fetch_assoc()){
            $Student = new Student( 
                $row["studencode"],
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
    
    
}
?>