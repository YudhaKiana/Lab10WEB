<aside>
<nav>
<?php if (Auth::check()): ?>
    <a href="<?= url('dashboard/index') ?>">Dashboard</a>
    <a href="<?= url('profil/index') ?>">Profil</a>
    <a href="<?= url('artikel/index') ?>">Daftar Artikel</a>
    <a href="<?= url('artikel/tambah') ?>">Tambah Artikel</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <a href="<?= url('admin/kelola') ?>">Kelola Pengguna</a>
    <?php endif; ?>
    <a href="<?= url('auth/logout') ?>">Logout</a>
<?php else: ?>
    <a href="<?= url('artikel/index') ?>">Daftar Artikel</a>
    <a href="<?= url('auth/login') ?>">Login</a>
    <a href="<?= url('auth/register') ?>">Registrasi</a>
<?php endif; ?>
</nav>
</aside>
