<?php $activeModule = $activeModule ?? ""; ?>
<nav>
    <a href="<?= e(url('home/index')) ?>" class="<?= $activeModule === 'home' ? 'active' : '' ?>">Home</a>
    <a href="<?= e(url('profil/index')) ?>" class="<?= $activeModule === 'profil' ? 'active' : '' ?>">Profil</a>
    <a href="<?= e(url('kontak/index')) ?>" class="<?= $activeModule === 'kontak' ? 'active' : '' ?>">Kontak</a>
    <a href="<?= e(url('artikel/index')) ?>" class="<?= $activeModule === 'artikel' ? 'active' : '' ?>">Daftar Artikel</a>
    <?php if (isLoggedIn()): ?>
        <a href="<?= e(url('artikel/tambah')) ?>">Tambah Artikel</a>
    <?php endif; ?>
    <?php if (Auth::check()): ?>
        <a href="<?= e(url('dashboard/index')) ?>" class="<?= $activeModule === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= e(url('user/index')) ?>" class="<?= $activeModule === 'user' ? 'active' : '' ?>">Data User</a>
        <?php if (Auth::hasRole('admin')): ?>
            <a href="<?= e(url('admin/kelola')) ?>" class="<?= $activeModule === 'admin' ? 'active' : '' ?>">Kelola (Admin)</a>
        <?php endif; ?>
        <a href="<?= e(url('auth/logout')) ?>">Logout (<?= e(Auth::user()['nama']) ?>)</a>
    <?php else: ?>
        <a href="<?= e(url('auth/login')) ?>" class="<?= $activeModule === 'auth' ? 'active' : '' ?>">Login</a>
        <a href="<?= e(url('auth/register')) ?>">Registrasi</a>
    <?php endif; ?>
</nav>
