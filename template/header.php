<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; }
    header { background: #2c3e50; color: #fff; padding: 10px 20px; }
    .layout { display: flex; min-height: 70vh; }
    nav { width: 200px; background: #ecf0f1; padding: 15px; }
    nav a { display: block; margin-bottom: 8px; color: #2c3e50; text-decoration: none; }
    main { flex: 1; padding: 20px; }
    footer { background: #2c3e50; color: #fff; text-align: center; padding: 8px; }
    table.data { border-collapse: collapse; width: 100%; }
    table.data th, table.data td { border: 1px solid #bbb; padding: 6px; text-align: left; }
    .ok { color: green; } .err { color: red; }
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
