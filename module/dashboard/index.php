<?php $user = Auth::user(); // route ini sudah dilindungi di index.php ($protectedRoutes) ?>
<section class="content">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?= e($user["nama"]) ?></strong>.</p>
    <p><strong>Email:</strong> <?= e($user["email"]) ?></p>
    <p><strong>Role:</strong> <?= e($user["role"]) ?></p>

    <ul>
        <li><a href="<?= e(url('artikel/tambah')) ?>">Tambah artikel</a></li>
        <li><a href="<?= e(url('profil/index')) ?>">Lihat profil</a></li>
        <?php if (Auth::hasRole("admin")): ?>
            <li><a href="<?= e(url('admin/kelola')) ?>">Kelola pengguna (admin)</a></li>
        <?php endif; ?>
        <li><a href="<?= e(url('auth/logout')) ?>">Logout</a></li>
    </ul>
</section>
