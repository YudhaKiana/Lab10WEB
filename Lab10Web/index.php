<?php
// Session harus dimulai paling awal, sebelum ada output
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax"
]);
session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Ambil path dari PATH_INFO (fallback: REQUEST_URI)
$path = $_SERVER["PATH_INFO"] ?? null;
if ($path === null) {
    $uri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
    $path = (strpos($uri, BASE_URL) === 0) ? substr($uri, strlen(BASE_URL)) : $uri;
    if (basename($path) === "index.php") {
        $path = "";
    }
}
if (trim($path, "/") === "") {
    $path = "/artikel/index";
}

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist route
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php"
];

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus"
];

// Route yang wajib role tertentu
$roleRoutes = [
    "admin/kelola" => "admin"
];

if (isset($roleRoutes[$routeKey])) {
    Auth::requireRole($roleRoutes[$routeKey]);
} elseif (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Logout & hapus melakukan redirect, jalankan sebelum output template
if ($routeKey === "auth/logout" || $routeKey === "artikel/hapus") {
    require $routes[$routeKey];
    exit;
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
