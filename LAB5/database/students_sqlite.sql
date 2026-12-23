CREATE TABLE IF NOT EXISTS students (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    studentcode VARCHAR(20)  NOT NULL UNIQUE,
    fullname    VARCHAR(100) NOT NULL,
    phone       VARCHAR(20),
    gender      VARCHAR(20)  NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (studentcode, fullname, phone, gender) VALUES
('SV001', 'Nguyễn Văn A',    NULL, 'nam'),
('SV002', 'Nguyễn Thị B',    NULL, 'nữ'),
('SV003', 'Trần Thanh Hoài', NULL, 'nam'),
('SV004', 'Võ Phi Thái',     NULL, 'nữ'),
('SV005', 'Định Xuân Nội',   NULL, 'nữ');