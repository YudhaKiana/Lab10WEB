<?php
// Dijalankan dari router sebelum template (redirect). Hanya via POST + CSRF.
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !Auth::verifyCsrf($_POST["csrf_token"] ?? "")) {
    http_response_code(400);
    exit("400 - Permintaan tidak valid.");
}

$id = (int) ($_POST["id"] ?? 0);
if ($id > 0) {
    try {
        (new Database())->deleteArtikel($id);
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}
header("Location: " . url("artikel/index"));
exit;
