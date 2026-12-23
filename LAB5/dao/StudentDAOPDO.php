<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAOPDO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    // Ánh xạ một dòng trong bảng students thành một đối tượng Student
    private function toStudent(array $row): Student
    {
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id = (int)$row["id"];
        $student->createdAt = $row["created_at"];
        return $student;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $this->conn->query($sql);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->toStudent($row);
        }
        return $students;
    }

    public function getById(int $id): ?Student
    {
        $sql = "SELECT * FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":id" => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);   // không có dòng nào thì trả về false
        return $row ? $this->toStudent($row) : null;
    }

    public function search(string $keyword): array
    {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        // Dấu % nằm trong giá trị, không nằm trong câu SQL
        $stmt->execute([":keyword" => "%" . $keyword . "%"]);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->toStudent($row);
        }
        return $students;
    }

    public function insert(Student $student): bool
    {
        // Cột created_at là NOT NULL và không có giá trị mặc định nên phải tự điền NOW()
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender, created_at)
                VALUES (:studentcode, :fullname, :phone, :gender, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":studentcode" => $student->studentCode,
            ":fullname"    => $student->fullName,
            ":phone"       => $student->phone,
            ":gender"      => $student->gender
        ]);
    }

    public function update(Student $student): bool
    {
        $sql = "UPDATE students
                SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":studentcode" => $student->studentCode,
            ":fullname"    => $student->fullName,
            ":phone"       => $student->phone,
            ":gender"      => $student->gender,
            ":id"          => $student->id
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->rowCount() > 0;   // false: không có sinh viên nào mang id này
    }
}
