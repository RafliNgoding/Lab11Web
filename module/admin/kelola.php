<?php
// Route admin/kelola sudah dijaga Auth::requireRole("admin") di index.php ($adminRoutes).
// Dipanggil lagi di sini sebagai "sabuk pengaman" kalau suatu saat route dipindah.
Auth::requireRole("admin");

$db = new Database();
$users = $db->getAllUsers();
$jumlahAdmin = count(array_filter($users, fn($u) => $u["role"] === "admin"));
?>
<section class="content">
    <h2>Kelola Pengguna (Admin)</h2>
    <p>Total pengguna: <strong><?= count($users) ?></strong> &middot; Admin: <strong><?= $jumlahAdmin ?></strong>
       &middot; User biasa: <strong><?= count($users) - $jumlahAdmin ?></strong></p>
    <p><a href="<?= e(url('user/index')) ?>">Buka daftar pengguna (tambah / ubah / hapus)</a></p>

    <table>
        <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
        <tbody>
        <?php foreach ($users as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row["nama"]) ?></td>
                <td><?= e($row["email"]) ?></td>
                <td><span class="badge badge-<?= $row["role"] === "admin" ? "publish" : "draft" ?>"><?= e($row["role"]) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
