<?php
$pesan = "";
$sukses = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sukses = $db->registerUser($nama, $email, $hash);
                $pesan = $sukses
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<p style="color:<?= $sukses ? 'green' : 'red' ?>"><?= e($pesan) ?></p>
<form method="post">
    <p><label>Nama</label><br>
    <input type="text" name="nama" required></p>
    <p><label>Email</label><br>
    <input type="email" name="email" required></p>
    <p><label>Password</label><br>
    <input type="password" name="password" minlength="8" required></p>
    <p><label>Konfirmasi Password</label><br>
    <input type="password" name="konfirmasi" minlength="8" required></p>
    <button type="submit">Daftar</button>
</form>
<p><a href="<?= url('auth/login') ?>">Sudah punya akun? Login</a></p>
