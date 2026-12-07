<?php
$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$db = new Database();
$artikel = $db->getArtikel($id);

if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");
    $artikel["judul"] = $judul;
    $artikel["isi"] = $isi;

    if (!Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
        $pesan = "Token keamanan tidak valid.";
    } elseif ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        try {
            if ($db->updateArtikel($id, $judul, $isi)) {
                header("Location: " . url("artikel/index"));
                exit;
            }
            $pesan = "Gagal mengubah artikel.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan.";
        }
    }
}

$form = new Form(url("artikel/ubah?id=" . $id), "post", "Perbarui");
$form->addField("csrf_token", "", "hidden", Auth::csrfToken());
$form->addField("id", "", "hidden", $id);
$form->addField("judul", "Judul", "text", $artikel["judul"], "required");
$form->addField("isi", "Isi", "textarea", $artikel["isi"], "required");
?>
<h2>Ubah Artikel</h2>
<p style="color:red"><?= e($pesan) ?></p>
<?php $form->display(); ?>
