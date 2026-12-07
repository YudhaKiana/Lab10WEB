<?php
$pesan = "";
$judul = "";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
        $pesan = "Token keamanan tidak valid.";
    } elseif ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->insertArtikel($judul, $isi)) {
                header("Location: " . url("artikel/index"));
                exit;
            }
            $pesan = "Gagal menyimpan artikel.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan.";
        }
    }
}

$form = new Form("", "post", "Simpan");
$form->addField("csrf_token", "", "hidden", Auth::csrfToken());
$form->addField("judul", "Judul", "text", $judul, "required");
$form->addField("isi", "Isi", "textarea", $isi, "required");
?>
<h2>Tambah Artikel</h2>
<p style="color:red"><?= e($pesan) ?></p>
<?php $form->display(); ?>
