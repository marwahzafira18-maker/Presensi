<?php
require_once __DIR__ . '/../config/app.php';

require_post();

$name     = trim($_POST['name'] ?? '');
$username = trim($_POST['username'] ?? '');
$kelasId  = (int) ($_POST['kelas_id'] ?? 0);
$password = $_POST['password'] ?? '';

$errors = [];

if ($name === '' || mb_strlen($name) > 100) {
    $errors[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
}
if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $username)) {
    $errors[] = 'Username harus 3–30 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
}
if ($kelasId <= 0 || !db_one('SELECT id FROM kelas WHERE id = ? LIMIT 1', 'i', [$kelasId])) {
    $errors[] = 'Silakan pilih kelas yang valid.';
}
if (strlen($password) < 6) {
    $errors[] = 'Password minimal 6 karakter.';
}

// Pastikan username belum digunakan akun lain.
if (!$errors && db_one('SELECT id FROM users WHERE username = ? LIMIT 1', 's', [$username])) {
    $errors[] = 'Username sudah digunakan. Silakan pilih username lain.';
}

if ($errors) {
    remember_input(['name' => $name, 'username' => $username, 'kelas_id' => $kelasId ?: '']);
    foreach ($errors as $msg) {
        flash('danger', $msg);
    }
    redirect('register.php');
}

db_exec(
    'INSERT INTO users (nama, username, password, role, kelas_id) VALUES (?, ?, ?, ?, ?)',
    'ssssi',
    [$name, $username, password_hash($password, PASSWORD_DEFAULT), 'siswa', $kelasId]
);

flash('success', 'Pendaftaran berhasil. Silakan login dengan username dan password Anda.');
redirect('login.php');
