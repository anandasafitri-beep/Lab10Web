<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<link rel="icon" href="data:,">
<link rel="stylesheet" href="<?= e(url("assets/style.css")) ?>">
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if (isset($_SESSION["flash"])): ?>
<div class="pesan <?= e($_SESSION["flash"]["tipe"]) ?>"><?= e($_SESSION["flash"]["pesan"]) ?></div>
<?php unset($_SESSION["flash"]); endif; ?>
