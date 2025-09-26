CREATE DATABASE phpnative;
USE phpnative;

CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

CREATE TABLE mahasiswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE mata_kuliah (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    semester INT NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    deskripsi TEXT
);

CREATE TABLE nilai (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mahasiswa_id INT,
    mata_kuliah_id INT,
    nilai DECIMAL(4,2),
    semester VARCHAR(10),
    tahun_akademik VARCHAR(20),
    FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id),
    FOREIGN KEY (mata_kuliah_id) REFERENCES mata_kuliah(id)
);

-- Data sample
INSERT INTO admin (username, password, nama) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

INSERT INTO mahasiswa (nim, nama, jurusan, password) VALUES 
('23060001', 'Fransisco Reyhan Fifaldi', 'Sistem dan Teknologi Informasi', MD5('fransiscomandala')),
('23060002', 'Aurelia Vionna Michelle Kurniawan', 'Sistem dan Teknologi Informasi', MD5('Viomic26')),
('23060003', 'Ilhan Awafi', 'Sistem dan Teknologi Informasi', MD5('#')),
('23060004', 'Maisaroh', 'Sistem dan Teknologi Informasi', MD5('-')),
('23060005', 'Muhammad Mauribi', 'Sistem dan Teknologi Informasi', MD5('/'));

INSERT INTO mata_kuliah (kode, nama, sks, semester, jurusan, deskripsi) VALUES 
('23STKU1153', 'Teori Ekonomi', 3, 1, 'Umum', 'Mata kuliah tentang teori ekonomi dasar'),
('23STKN1112', 'Bahasa Indonesia', 3, 1, 'Umum', 'Mata kuliah tentang bahasa Indonesia'),
('23STKT1163', 'Matematika Diskrit', 3, 1, 'Umum', 'Mata kuliah tentang matematika diskrit'),
('23STKU1123', 'Bahasa Inggris', 3, 1, 'Umum', 'Mata kuliah tentang bahasa Inggris'),
('23STKU1143', 'Pengantar Manajemen', 3, 1, 'Umum', 'Mata kuliah tentang pengantar manajemen'),
('23STKU1133', 'Algoritma Dan Pemrograman', 3, 1, 'Sistem dan Teknologi Informasi', 'Mata kuliah tentang algoritma dan pemrograman'),
('23STKT1173', 'Pengantar Sistem Dan Teknologi Informasi', 3, 1, 'Sistem dan Teknologi Informasi', 'Mata kuliah tentang pengantar sistem dan teknologi informasi');
