<?php
require_once __DIR__ . '/../config/app.php';

$me = require_role('superadmin');
require_post();

$action = $_POST['action'] ?? '';
$back   = 'views/admin/admins.php';

if ($action === 'add') {
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || mb_strlen($nama) > 100) {
        flash('danger', 'Nama wajib diisi (maksimal 100 karakter).');
    } elseif (!preg_match('/^[0-9A-Za-z._-]{4,30}$/', $username)) {
        flash('danger', 'Username harus 4-30 karakter (huruf, angka, titik, strip, underscore).');
    } elseif (strlen($password) < 8) {
        flash('danger', 'Password admin minimal 8 karakter.');
    } elseif (db_one('SELECT id FROM users WHERE username = ? LIMIT 1', 's', [$username])) {
        flash('danger', 'Username sudah dipakai.');
    } else {
        db_exec(
            'INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)',
            'ssss',
            [$nama, $username, password_hash($password, PASSWORD_DEFAULT), 'admin']
        );
        flash('success', 'Admin baru berhasil ditambahkan.');
    }
    redirect($back);
}

$id = (int) ($_POST['id'] ?? 0);
$target = db_one("SELECT id, nama FROM users WHERE id = ? AND role = 'admin' LIMIT 1", 'i', [$id]);
if (!$target) {
    flash('danger', 'Admin tidak ditemukan.');
    redirect($back);
}

if ($action === 'reset') {
    $password = $_POST['password'] ?? '';
    if (strlen($password) < 8) {
        flash('danger', 'Password baru minimal 8 karakter.');
    } else {
        db_exec('UPDATE users SET password = ? WHERE id = ?', 'si', [password_hash($password, PASSWORD_DEFAULT), $id]);
        flash('success', 'Password ' . $target['nama'] . ' berhasil direset.');
    }
} elseif ($action === 'delete') {
    if ($id === (int) $me['id']) {
        flash('danger', 'Anda tidak bisa menghapus akun sendiri.');
    } else {
        try {
            db_exec("DELETE FROM users WHERE id = ? AND role = 'admin'", 'i', [$id]);
            flash('success', 'Admin ' . $target['nama'] . ' dihapus.');
        } catch (mysqli_sql_exception $ex) {
            flash('danger', 'Admin tidak bisa dihapus karena masih terhubung dengan data lain.');
        }
    }
} else {
    flash('danger', 'Aksi tidak dikenal.');
}
redirect($back);
