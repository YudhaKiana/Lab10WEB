<?php
// ===== Konfigurasi database =====
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "lab10web");

// ===== Base URL (sesuaikan dengan nama folder project) =====
define("BASE_URL", "/Lab10Web");

// ===== Helper =====
function url($path = "")
{
    return BASE_URL . "/" . ltrim($path, "/");
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
