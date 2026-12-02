<?php
/**
 * Layout pembuka. Variabel yang diharapkan dari halaman pemanggil:
 *   $user        => hasil require_role()
 *   $pageTitle   => judul halaman
 *   $activeMenu  => key menu yang aktif
 */
$flashes = get_flashes();
$icons = [
    'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
    'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-5.5 6.5-5.5s5.9 1.9 6.5 5.5"/><path d="M16 4.6a3.5 3.5 0 010 6.8M18 14.8c2 .6 3.2 2.3 3.5 5.2"/>',
    'admins' => '<path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z"/>',
    'tahun' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
    'kelas' => '<path d="M4 5.5A2.5 2.5 0 016.5 3H20v16H6.5A2.5 2.5 0 004 21.5z"/><path d="M4 5.5v16"/>',
    'jadwal' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'izin' => '<path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8z"/><path d="M14 3v5h5M9 14l2 2 4-4"/>',
    'rekap' => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    'presensi' => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/>',
    'riwayat' => '<path d="M3 12a9 9 0 109-9 9 9 0 00-6.4 2.6L3 8"/><path d="M3 3v5h5M12 8v4l3 2"/>',
];
$initial = mb_strtoupper(mb_substr($user['nama'], 0, 1));
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> - <?= e(APP_NAME) ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css') . '?v=' . @filemtime(__DIR__ . '/../../assets/css/style.css')) ?>">
</head>
<body>
<a class="skip-link" href="#konten">Lewati ke konten</a>
<div class="app">
    <aside class="sidebar no-print" id="sidebar">
        <div class="sidebar-brand">
            <span class="logo">SP</span>
            <span><?= e(APP_NAME) ?><small><?= e(role_label($user['role'])) ?></small></span>
        </div>
        <nav class="sidebar-nav">
            <?php foreach (menu_items($user['role']) as [$key, $label, $path]): ?>
                <a href="<?= e(url($path)) ?>" class="<?= $key === $activeMenu ? 'active' : '' ?>"<?= $key === $activeMenu ? ' aria-current="page"' : '' ?>><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><?= $icons[$key] ?? '<circle cx="12" cy="12" r="3"/>' ?></svg><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-user">
            <div class="user-row"><span class="avatar" aria-hidden="true"><?= e($initial) ?></span><div style="min-width:0"><strong><?= e($user['nama']) ?></strong><small><?= e($user['username']) ?></small></div></div>
            <form method="post" action="<?= e(url('actions/logout.php')) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-light btn-block">Logout</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar no-print">
            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">&#9776;</button>
            <h1><?= e($pageTitle) ?></h1>
            <span class="topbar-date"><?= e(hari_indo(date('Y-m-d')) . ', ' . tgl_indo(date('Y-m-d'))) ?></span>
        </header>

        <main class="content" id="konten">
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?>" role="alert"><?= e($f['msg']) ?></div>
            <?php endforeach; ?>
