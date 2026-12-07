<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user["nama"]) ?>.</p>
<p>Email: <?= e($user["email"]) ?></p>
<p>Role: <?= e($user["role"]) ?></p>
<a href="<?= url('auth/logout') ?>">Logout</a>
