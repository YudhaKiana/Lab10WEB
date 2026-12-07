<?php
$db = new Database();
$data = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<?php if (Auth::check()): ?>
    <p><a href="<?= url('artikel/tambah') ?>">+ Tambah Artikel</a></p>
<?php endif; ?>
<table>
    <tr><th>ID</th><th>Judul</th><th>Isi</th><?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?></tr>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= (int) $row["id"] ?></td>
        <td><?= e($row["judul"]) ?></td>
        <td><?= e(mb_strimwidth($row["isi"], 0, 100, "...")) ?></td>
        <?php if (Auth::check()): ?>
        <td>
            <a href="<?= url('artikel/ubah?id=' . (int) $row['id']) ?>">Ubah</a>
            <form method="post" action="<?= url('artikel/hapus') ?>" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="csrf_token" value="<?= e(Auth::csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if (!$data): ?><tr><td colspan="4">Belum ada artikel.</td></tr><?php endif; ?>
</table>
