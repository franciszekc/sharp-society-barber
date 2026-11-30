<?php

// Strona główna panelu klienta.

require_once '../../config/database.php';
require_once '../../includes/auth.php';

requireLogin('../login.php');
refreshUserSession($pdo, '../login.php');
requireRole('client');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Imię zalogowanego klienta do nagłówka panelu.
$firstName = htmlspecialchars(
    $_SESSION['user_name'],
    ENT_QUOTES,
    'UTF-8'
);

?>
<!-- Widok strony: Strona główna panelu klienta -->
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel klienta — Sharp Society Barber</title>
    <link rel="stylesheet" href="../css/style-client-index.css">
    <link rel="stylesheet" href="../css/style-variables.css">
    <link rel="stylesheet" href="../css/style-base.css">
    <link rel="stylesheet" href="../css/style-components.css">
    <link rel="stylesheet" href="../css/style-layout.css">
    <link rel="stylesheet" href="../css/style-client-common.css">
    <link rel="stylesheet" href="../css/style-public-index.css">
</head>
<body class="ssb ssb-client ssb-client-home">
    <header class="ssb-header">
        <a class="ssb-brand" href="../index.php">SHARP SOCIETY<small>BARBER</small></a>
        <nav class="ssb-nav" aria-label="Panel klienta">
            <a href="index.php" aria-current="page">Panel główny</a>
            <a href="services.php">Usługi</a>
            <a href="reservations.php">Moje rezerwacje</a>
            <a href="../profile.php">Mój profil</a>
            <form action="../logout.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Wyloguj</button>
            </form>
        </nav>
    </header>

    <!-- Zawartość główna panelu. -->

    <main class="hero">
        <div class="hero-art"><img src="../assets/images/guitar-mural.webp" alt="Gitara i wzmacniacz"></div>
        <div class="hero-copy">
            <p class="ssb-kicker">Panel klienta / Sharp Society</p>
            <h1><span>STAY SHARP.</span><span>STAY LOUD.</span></h1>
            <p class="tagline">Witaj, <?= $firstName ?>!</p>
            <p>Wybierz usługę, barbera i swój termin.</p>
            <div class="hero-actions">
                <a class="ssb-button ssb-button-light" href="services.php">Umów wizytę →</a>
                <a class="ssb-button ssb-button-outline" href="reservations.php">Moje rezerwacje</a>
            </div>
        </div>
    </main>

</body>
</html>
