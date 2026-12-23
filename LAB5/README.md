# Lab 05 - Kết nối và truy vấn cơ sở dữ liệu với PDO

## Chạy thử

1. Mở XAMPP, bật Apache và MySQL.
2. Cần có cơ sở dữ liệu `students`. Chưa có thì tạo trong phpMyAdmin rồi Import file `database/students.sql`.
3. Mở `http://localhost/TRANTHEDUY_LTW1/LAB5/`

| File | Nội dung |
|---|---|
| `testPDO/test-pdo1.php` | Kết nối và truy vấn MySQL |
| `testPDO/test-pdo2.php` | Kết nối và truy vấn SQLite |
| `testPDO/test-pdo3.php` | Tìm kiếm sinh viên theo họ tên |
| `testPDO/test-pdo4.php` | Thêm, sửa, xóa, tìm kiếm |
| `testPDO/test-pdo5.php` | Kết nối SQL Server |
| `config/DatabasePDO.php`, `dao/StudentDAOPDO.php` | Lớp kết nối và lớp truy vấn dùng cho `index.php`, `detail.php`, `add.php`, `edit.php`, `delete.php` |

## PDO với MySQL và SQLite

**Giống nhau:** sau khi kết nối, code giống hệt nhau: `query()`, `prepare()`, `execute()`, `fetchAll()`, bắt lỗi bằng `PDOException`, đóng kết nối bằng cách gán `null`.

**Khác nhau:**

| | MySQL | SQLite |
|---|---|---|
| Nơi lưu | Trên MySQL Server, phải bật server | Trong một file `.sqlite`, không cần server |
| DSN | Cần host, port, tên database | Chỉ cần đường dẫn file |
| Tài khoản | Cần username, password | Không cần |
| Tự tăng | `AUTO_INCREMENT` | `AUTOINCREMENT` |
| Thời gian hiện tại | `NOW()` | `CURRENT_TIMESTAMP` |

File `.sqlite` là file nhị phân do SQLite tạo ra. Đổi đuôi file `.sql` thành `.sqlite` thì PDO không đọc được.

## Prepared Statement

- Positional Parameter: `WHERE id = ?`, truyền `[$id]` theo đúng thứ tự.
- Named Parameter: `WHERE id = :id`, truyền `[":id" => $id]`, không phụ thuộc thứ tự nên dễ đọc hơn.

Cả hai đều gửi dữ liệu tách khỏi câu SQL nên chống được SQL Injection.

## So sánh DSN

| Hệ quản trị | DSN |
|---|---|
| MySQL | `mysql:host=localhost;port=3306;dbname=students;charset=utf8mb4` |
| SQLite | `sqlite:C:/duong-dan/student_db.sqlite` |
| SQL Server | `sqlsrv:Server=localhost\SQLEXPRESS;Database=student_db;TrustServerCertificate=true` |

MySQL dùng `host` và `dbname`, SQL Server dùng `Server` và `Database`, SQLite chỉ có đường dẫn file.

## Cài pdo_sqlsrv cho SQL Server

1. Cài SQL Server Express và SSMS. Trong SSMS chạy `CREATE DATABASE student_db;`
2. Cài Microsoft ODBC Driver 18 for SQL Server (x64).
3. Mở `testPDO/test-pdo5.php` xem PHP đang là bản nào (ví dụ: PHP 8.3, TS, x64).
4. Tải Microsoft Drivers for PHP for SQL Server **5.13.3** tại <https://github.com/microsoft/msphpsql/releases>. Bản 5.14 trở lên không còn hỗ trợ PHP 8.3.
5. Chép file `php_pdo_sqlsrv` đúng bản PHP, TS/NTS và x64 vào `D:\xampp\php\ext`.
6. Trong `D:\xampp\php\php.ini` thêm dòng `extension=` kèm tên file vừa chép, bỏ đuôi `.dll`.
7. Khởi động lại Apache rồi mở lại `test-pdo5.php`.

Tài liệu gốc: <https://learn.microsoft.com/en-us/sql/connect/php/windows-install>
