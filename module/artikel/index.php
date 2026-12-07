<?php
$db = new Database();
$daftar = $db->get("artikel", [], "id DESC");
?>
<section class="content">
    <h2>Daftar Artikel</h2>
    <?php if (isLoggedIn()): ?>
        <p><a href="<?= e(url('artikel/tambah')) ?>">+ Tambah Artikel</a></p>
    <?php else: ?>
        <p><small>Login untuk menambah, mengubah, atau menghapus artikel.</small></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><?php if (isLoggedIn()): ?><th>Aksi</th><?php endif; ?></tr>
        </thead>
        <tbody>
        <?php if (!$daftar): ?>
            <tr><td colspan="7">Belum ada artikel.</td></tr>
        <?php else: foreach ($daftar as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row['judul']) ?><br><small><?= e(ringkasTeks($row['isi'], 60)) ?></small></td>
                <td><?= e($row['kategori']) ?></td>
                <td><span class="badge badge-<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                <td><?= e(str_replace(',', ', ', $row['tag'])) ?></td>
                <td><?= e(date('d-m-Y', strtotime($row['created_at']))) ?></td>
                <?php if (isLoggedIn()): ?>
                <td>
                    <a href="<?= e(url('artikel/ubah')) ?>?id=<?= (int)$row['id'] ?>">Edit</a> |
                    <form class="inline" method="post" action="<?= e(url('artikel/hapus')) ?>" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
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
