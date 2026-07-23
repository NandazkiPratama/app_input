CREATE DATABASE IF NOT EXISTS app_input
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE app_input;

-- =====================================
-- USERS
-- =====================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,

    role ENUM('admin','dosen','mahasiswa') NOT NULL DEFAULT 'mahasiswa',

    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',

    email VARCHAR(100) DEFAULT NULL,

    last_login DATETIME DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================
-- MAHASISWA
-- =====================================
CREATE TABLE IF NOT EXISTS mahasiswa (

    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT DEFAULT NULL,

    nim VARCHAR(20) NOT NULL UNIQUE,

    nama VARCHAR(100) NOT NULL,

    jurusan VARCHAR(100) NOT NULL,

    semester INT DEFAULT 1,

    angkatan YEAR DEFAULT NULL,

    email VARCHAR(100) DEFAULT NULL,

    no_hp VARCHAR(20) DEFAULT NULL,

    alamat TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_mahasiswa_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL
);

-- =====================================
-- DOSEN
-- =====================================
CREATE TABLE IF NOT EXISTS dosen (

    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    nidn VARCHAR(30) UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    no_hp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_dosen_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL
);

-- =====================================
-- MATA KULIAH
-- =====================================

CREATE TABLE IF NOT EXISTS mata_kuliah (

    id INT AUTO_INCREMENT PRIMARY KEY,
    kodeMk VARCHAR(20) NOT NULL UNIQUE,
    namaMk VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    semester INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    ON UPDATE CURRENT_TIMESTAMP

);


-- =====================================
-- KRS
-- =====================================

CREATE TABLE IF NOT EXISTS krs (

    id INT AUTO_INCREMENT PRIMARY KEY,

    mahasiswa_id INT NOT NULL,

    mata_kuliah_id INT NOT NULL,

    status ENUM('Pending','Approved','Rejected')
        DEFAULT 'Pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_krs_mahasiswa
        FOREIGN KEY (mahasiswa_id)
        REFERENCES mahasiswa(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_krs_matakuliah
        FOREIGN KEY (mata_kuliah_id)
        REFERENCES mata_kuliah(id)
        ON DELETE CASCADE

);

-- Migrasi struktur lama harus berlangsung sebelum data awal diinsert.
DELIMITER //
CREATE PROCEDURE upgrade_app_input_schema()
BEGIN
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'status') THEN ALTER TABLE users ADD COLUMN status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif' AFTER role; END IF;
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'email') THEN ALTER TABLE users ADD COLUMN email VARCHAR(100) DEFAULT NULL AFTER status; END IF;
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'last_login') THEN ALTER TABLE users ADD COLUMN last_login DATETIME DEFAULT NULL AFTER email; END IF;
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'mahasiswa' AND column_name = 'user_id') THEN ALTER TABLE mahasiswa ADD COLUMN user_id INT DEFAULT NULL AFTER id; END IF;
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'mahasiswa' AND column_name = 'semester') THEN ALTER TABLE mahasiswa ADD COLUMN semester INT DEFAULT 1 AFTER jurusan; END IF;
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'mahasiswa' AND column_name = 'angkatan') THEN ALTER TABLE mahasiswa ADD COLUMN angkatan YEAR DEFAULT NULL AFTER semester; END IF;
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'mahasiswa' AND column_name = 'email') THEN ALTER TABLE mahasiswa ADD COLUMN email VARCHAR(100) DEFAULT NULL AFTER angkatan; END IF;
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'mahasiswa' AND column_name = 'no_hp') THEN ALTER TABLE mahasiswa ADD COLUMN no_hp VARCHAR(20) DEFAULT NULL AFTER email; END IF;
END //
DELIMITER ;
CALL upgrade_app_input_schema();
DROP PROCEDURE upgrade_app_input_schema;



-- =====================================
-- DATA AWAL USER
-- =====================================

INSERT INTO users
(nama,username,password,role,status,email)

VALUES

(
'Administrator',
'admin',
'$2y$10$Xa8QTTwVlJ94KzyaPrsx3.K4gk0TUj/OzdkT3inLDEus72OZmHqI.',
'admin',
'aktif',
'admin@appinput.com'
),

(
'Budi Santoso',
'20230001',
'$2y$10$07fH3KG13TMsF4Kpg3Yhbe8E3K2oBkEzHSKVRJKHfSH09IfwFkwDG',
'mahasiswa',
'aktif',
'budi@appinput.com'
),

(
'Sari Wulandari',
'20230002',
'$2y$10$cPir1BpbUV3tA2MLjfASkuHwIHf/rRMMKtAZINfvBAHnkaC4.c6IO',
'mahasiswa',
'aktif',
'sari@appinput.com'
)

ON DUPLICATE KEY UPDATE

nama=VALUES(nama),
password=VALUES(password),
role=VALUES(role),
status=VALUES(status),
email=VALUES(email);

-- =====================================
-- DATA AWAL MAHASISWA
-- =====================================

INSERT INTO mahasiswa
(user_id,nim,nama,jurusan,semester,angkatan,email,no_hp,alamat)

VALUES

(
2,
'20230001',
'Budi Santoso',
'Teknik Informatika',
6,
2023,
'budi@appinput.com',
'081234567890',
'Bandung'
),

(
3,
'20230002',
'Sari Wulandari',
'Sistem Informasi',
6,
2023,
'sari@appinput.com',
'081234567891',
'Jakarta'
)

ON DUPLICATE KEY UPDATE

nama=VALUES(nama),
jurusan=VALUES(jurusan),
semester=VALUES(semester),
angkatan=VALUES(angkatan),
email=VALUES(email),
no_hp=VALUES(no_hp),
alamat=VALUES(alamat);

-- =====================================
-- DATA AWAL DOSEN
-- =====================================

INSERT INTO users
(nama,username,password,role,status,email)

VALUES

(
'Dosen Demo',
'dosen01',
'$2y$10$Xa8QTTwVlJ94KzyaPrsx3.K4gk0TUj/OzdkT3inLDEus72OZmHqI.',
'dosen',
'aktif',
'dosen@appinput.com'
)

ON DUPLICATE KEY UPDATE
role='dosen';

INSERT INTO dosen
(user_id,nidn,nama,email,no_hp)

VALUES

(
(SELECT id FROM users WHERE username = 'dosen01'),
'0123456789',
'Dosen Demo',
'dosen@appinput.com',
'081234567892'
)

ON DUPLICATE KEY UPDATE
nama=VALUES(nama);

-- =====================================
-- DATA AWAL MATA KULIAH
-- =====================================

INSERT INTO mata_kuliah
(kodeMk, namaMk, sks, semester)

VALUES

('IF101', 'Algoritma dan Pemrograman', 3, 1),

('IF102', 'Matematika Diskrit', 3, 1),

('IF103', 'Pengantar Teknologi Informasi', 2, 1),

('IF201', 'Struktur Data', 3, 2),

('IF202', 'Basis Data', 3, 2),

('IF203', 'Pemrograman Berorientasi Objek', 3, 2),

('IF301', 'Jaringan Komputer', 3, 3),

('IF302', 'Sistem Operasi', 3, 3),

('IF401', 'Rekayasa Perangkat Lunak', 3, 4),

('IF402', 'Pemrograman Mobile', 3, 4)

ON DUPLICATE KEY UPDATE

namaMk = VALUES(namaMk),
sks = VALUES(sks),
semester = VALUES(semester);

-- Hubungkan data lama berdasarkan username=NIM/NIDN. Relasi ini membuat
-- login dapat mengirim NIM/NIDN untuk membuka dashboard yang tepat.
UPDATE mahasiswa m
JOIN users u ON u.username = m.nim AND u.role = 'mahasiswa'
SET m.user_id = u.id;

UPDATE dosen d
JOIN users u ON (u.username = d.nidn OR u.email = d.email) AND u.role = 'dosen'
SET d.user_id = u.id;
