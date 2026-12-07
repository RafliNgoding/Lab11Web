<?php
$namaMahasiswa = "Rafli Putra Sudrajat";
$emailMahasiswa = "rafli.312510326@mhs.pelitabangsa.ac.id";
$bio = "Mahasiswa Teknik Informatika yang sedang mempelajari arsitektur aplikasi web modular menggunakan PHP, OOP, dan routing berbasis whitelist.";
?>
<section class="content">
    <?php if (Auth::check()): $akun = Auth::user(); ?>
        <h2>Akun Saya</h2>
        <p><strong>Nama:</strong> <?= e($akun["nama"]) ?></p>
        <p><strong>Email:</strong> <?= e($akun["email"]) ?></p>
        <p><strong>Role:</strong> <?= e($akun["role"]) ?></p>
        <hr>
    <?php endif; ?>
    <h2>Profil Pengguna</h2>
    <p><strong>Nama:</strong> <?= e($namaMahasiswa) ?></p>
    <p>
        <strong>Email:</strong> <?= e($emailMahasiswa) ?>
        (Status: <?= validasiEmail($emailMahasiswa) ? 'Valid' : 'Tidak Valid' ?>)
    </p>
    <p><strong>Bio Singkat:</strong> <?= e(ringkasTeks($bio, 80)) ?></p>
</section>
