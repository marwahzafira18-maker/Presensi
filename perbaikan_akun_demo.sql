-- Jalankan SETELAH database.sql utama diimpor.
-- Menambahkan kelas aktif dan akun demo tanpa menghapus data yang sudah ada.
USE db_presensi;

INSERT INTO tahun_ajaran (nama, semester, aktif)
VALUES ('2026/2027', 'Ganjil', 1)
ON DUPLICATE KEY UPDATE aktif = 1;

INSERT IGNORE INTO kelas (nama_kelas, tahun_ajaran_id, wali_id)
SELECT 'XI PPLG 1', id, NULL FROM tahun_ajaran
WHERE nama = '2026/2027' AND semester = 'Ganjil';

INSERT IGNORE INTO kelas (nama_kelas, tahun_ajaran_id, wali_id)
SELECT 'XI PPLG 2', id, NULL FROM tahun_ajaran
WHERE nama = '2026/2027' AND semester = 'Ganjil';

-- Akun demo Admin dan Siswa. Password disimpan menggunakan password_hash().
INSERT IGNORE INTO users (nama, username, password, role, kelas_id)
VALUES
('Admin Demo', 'admin_demo', '$2y$12$XeSHBN/CHvBmLUafqc0NKem2XTkvFEVKC6EW29HmZrSIuqFuWgshq', 'admin', NULL);

INSERT IGNORE INTO users (nama, username, password, role, kelas_id)
SELECT 'Siswa Demo', 'siswa_demo',
       '$2y$12$UJdFqU7ZIYlAnXsjlaHtjuIqhbQxMUCYAp.USyEXWQXSe4qefDFCy',
       'siswa', k.id
FROM kelas k
JOIN tahun_ajaran ta ON ta.id = k.tahun_ajaran_id
WHERE k.nama_kelas = 'XI PPLG 1'
  AND ta.nama = '2026/2027'
  AND ta.semester = 'Ganjil'
LIMIT 1;
