<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab10Web - Praktikum 11</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; }
        header { background: #1f4e79; color: #fff; padding: 14px 24px; }
        .wrap { display: flex; min-height: 80vh; }
        aside { width: 200px; background: #dde6ee; padding: 16px; }
        aside nav a { display: block; padding: 6px 0; color: #1f4e79; text-decoration: none; }
        main { flex: 1; padding: 20px 28px; background: #fff; }
        input[type=text], input[type=email], input[type=password], textarea { width: 100%; max-width: 420px; padding: 6px; }
        button { padding: 6px 14px; cursor: pointer; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #bbb; padding: 6px 10px; }
        footer { text-align: center; padding: 12px; color: #555; }
    </style>
</head>
<body>
<header><h1 style="margin:0">Lab10Web - Autentikasi &amp; Manajemen Sesi</h1></header>
<div class="wrap">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
