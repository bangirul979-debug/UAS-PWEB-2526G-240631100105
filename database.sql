CREATE DATABASE db_mahasiswa;

USE db_mahasiswa;

CREATE TABLE mahasiswa (
id INT AUTO_INCREMENT PRIMARY KEY,
nim VARCHAR(20),
nama VARCHAR(100),
prodi VARCHAR(100),
angkatan INT,
alamat TEXT
);

INSERT INTO mahasiswa(nim,nama,prodi,angkatan,alamat)
VALUES
('240631100002','siti lutfia wardani','pendidikan informatika',2024,'Kamal'),
('230411100002','Siti Aminah','Sistem Informasi',2023,'Bangkalan'),
('230411100003','Muhammad Rizki','Teknik Informatika',2022,'Sampang'),
('230411100004','Nur Aisyah','Manajemen Informatika',2022,'Pamekasan'),
('230411100005','Dewi Lestari','Sistem Informasi',2024,'Sumenep');