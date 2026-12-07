<?php
$db = new Database();
$users = $db->getAllUsers();
?>
<section class="content">
    <h2>Daftar Pengguna</h2>
    <?php if (Auth::hasRole('admin')): ?>
        <p><a href="<?= e(url('user/tambah')) ?>">+ Tambah Pengguna Baru</a></p>
    <?php else: ?>
        <p><small>Hanya admin yang dapat menambah, mengubah, atau menghapus pengguna.</small></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><?php if (Auth::hasRole('admin')): ?><th>Aksi</th><?php endif; ?></tr>
        </thead>
        <tbody>
        <?php if (!$users): ?>
            <tr><td colspan="5">Belum ada data pengguna.</td></tr>
        <?php else: foreach ($users as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row['nama']) ?></td>
                <td><?= e($row['email']) ?></td>
                <td><?= e($row['role']) ?></td>
                <?php if (Auth::hasRole('admin')): ?>
                <td>
                    <a href="<?= e(url('user/ubah')) ?>?id=<?= (int)$row['id'] ?>">Edit</a> |
                    <form class="inline" method="post" action="<?= e(url('user/hapus')) ?>" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</section>
