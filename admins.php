<?php
require_once __DIR__ . '/../../config/app.php';

$user    = require_role('superadmin');
$flashes = get_flashes();
$admins  = db_all("SELECT id, nama, username, created_at FROM users WHERE role = 'admin' ORDER BY nama");
$active  = 'admins';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Admin - <?= e(APP_NAME) ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css') . '?v=' . @filemtime(__DIR__ . '/../../assets/css/style.css')) ?>">
</head>
<body>
<div class="sa-wrap">
    <aside class="sa-side">
        <h3><?= e(APP_NAME) ?></h3>
        <p><?= e($user['nama'] ?? $user['name'] ?? 'Super Admin') ?><br><small><?= e(role_label($user['role'])) ?></small></p>
        <?php foreach (menu_items($user['role']) as [$key, $label, $path]): ?>
            <a href="<?= e(url($path)) ?>" class="<?= $key === $active ? 'on' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
        <form method="post" action="<?= e(url('actions/logout.php')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="sa-logout">Logout</button>
        </form>
    </aside>

    <main class="sa-main">
        <h1>Kelola Admin</h1>

        <?php foreach ($flashes as $f): ?>
            <div class="alert alert-<?= e($f['type']) ?>" role="alert"><?= e($f['msg']) ?></div>
        <?php endforeach; ?>

        <section class="sa-card">
            <h2>Tambah Admin Baru</h2>
            <form method="post" action="<?= e(url('actions/admin_action.php')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <div class="sa-grid">
                    <div class="form-group"><label>Nama Lengkap</label>
                        <input type="text" name="nama" required maxlength="100"></div>
                    <div class="form-group"><label>Username</label>
                        <input type="text" name="username" required maxlength="30" pattern="[0-9A-Za-z._-]{4,30}"></div>
                    <div class="form-group"><label>Password (min. 8)</label>
                        <input type="password" name="password" required minlength="8" autocomplete="new-password"></div>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Admin</button>
            </form>
        </section>

        <section class="sa-card">
            <h2>Daftar Admin (<?= count($admins) ?>)</h2>
            <?php if (!$admins): ?>
                <p>Belum ada admin.</p>
            <?php else: ?>
            <div style="overflow-x:auto">
            <table class="sa-t">
                <thead><tr><th>Nama</th><th>Username</th><th>Dibuat</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($admins as $a): ?>
                    <tr>
                        <td><?= e($a['nama']) ?></td>
                        <td><?= e($a['username']) ?></td>
                        <td><?= e(tgl_indo($a['created_at'])) ?></td>
                        <td>
                            <form method="post" action="<?= e(url('actions/admin_action.php')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="reset">
                                <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                <input type="password" name="password" placeholder="Password baru" required minlength="8" autocomplete="new-password">
                                <button type="submit" class="btn">Reset</button>
                            </form>
                            <form method="post" action="<?= e(url('actions/admin_action.php')) ?>"
                                  onsubmit="return confirm('Hapus admin <?= e(addslashes($a['nama'])) ?>?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                <button type="submit" class="btn">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
