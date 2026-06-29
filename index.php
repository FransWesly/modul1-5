<?php
$modul = isset($_GET['modul']) ? (int)$_GET['modul'] : 1;
$modul = max(1, min(5, $modul));
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Android - 5 Modul</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="app-header">
        <h1>Belajar Android</h1>
        <p>Pembelajaran Interaktif Android, Kotlin & Android Studio</p>
    </header>

    <?php include 'includes/nav.php'; ?>

    <main class="container">
        <section id="modul-1" class="modul-content<?php echo $modul === 1 ? ' active' : ''; ?>">
            <?php include 'modules/modul1.php'; ?>
        </section>
        <section id="modul-2" class="modul-content<?php echo $modul === 2 ? ' active' : ''; ?>">
            <?php include 'modules/modul2.php'; ?>
        </section>
        <section id="modul-3" class="modul-content<?php echo $modul === 3 ? ' active' : ''; ?>">
            <?php include 'modules/modul3.php'; ?>
        </section>
        <section id="modul-4" class="modul-content<?php echo $modul === 4 ? ' active' : ''; ?>">
            <?php include 'modules/modul4.php'; ?>
        </section>
        <section id="modul-5" class="modul-content<?php echo $modul === 5 ? ' active' : ''; ?>">
            <?php include 'modules/modul5.php'; ?>
        </section>
    </main>

    <div id="toast-container" class="toast-container"></div>

    <script src="assets/js/app.js"></script>
    <?php include 'includes/toast.php'; ?>
</body>
</html>
