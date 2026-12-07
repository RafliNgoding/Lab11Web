<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular - Lab10Web</title>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
</head>
<body>
<div class="container">
<header>
    <h1>Aplikasi Modular PHP</h1>
    <p>Praktikum 10 &amp; 11: PHP OOP, Framework Modular, Autentikasi dan Session</p>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php renderFlashMessage(); ?>
