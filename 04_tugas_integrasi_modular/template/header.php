<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<link rel="stylesheet" href="<?= e(url("assets/style.css")) ?>">
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if (!empty($_SESSION["flash"])): ?>
<p class="flash"><?= e($_SESSION["flash"]) ?></p>
<?php unset($_SESSION["flash"]); endif; ?>
