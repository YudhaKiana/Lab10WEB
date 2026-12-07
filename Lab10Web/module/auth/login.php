<?php
if (Auth::check()) {
    header("Location: " . url("dashboard/index"));
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            // Jangan simpan password / password_hash ke session
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            header("Location: " . url("dashboard/index"));
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<p style="color:red"><?= e($pesan) ?></p>
<form method="post">
    <p><label>Email</label><br>
    <input type="email" name="email" required></p>
    <p><label>Password</label><br>
    <input type="password" name="password" required></p>
    <button type="submit">Login</button>
</form>
<p><a href="<?= url('auth/register') ?>">Belum punya akun? Registrasi</a></p>
