<?php
// Publiczna witryna informacyjna; rezerwacje wymagają zalogowania.
require_once __DIR__ . '/../includes/auth.php';

$panel = match (getUserRole()) {
    'admin' => 'admin/index.php',
    'employee' => 'employee/index.php',
    default => 'client/index.php'
};
$booking = isLoggedIn() && getUserRole() === 'client' ? 'client/services.php' : (isLoggedIn() ? $panel : 'login.php');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sharp Society Barber — Stay sharp. Stay loud.</title>
    <link rel="stylesheet" href="css/style-variables.css">
    <link rel="stylesheet" href="css/style-base.css">
    <link rel="stylesheet" href="css/style-components.css">
    <link rel="stylesheet" href="css/style-layout.css">
    <link rel="stylesheet" href="css/style-public-index.css">
</head>
<body class="ssb ssb-landing">
    <header class="ssb-header">
        <a class="ssb-brand" href="index.php">SHARP SOCIETY<small>BARBER</small></a>
        <nav class="ssb-nav" aria-label="Menu główne">
            <a href="#home">Strona główna</a>
            <a href="#services">Usługi</a>
            <a href="#about">O nas</a>
            <a href="#contact">Kontakt</a>
        </nav>
        <div class="hero-actions" style="margin:0">
            <?php if (isLoggedIn()): ?>
                <a class="ssb-button ssb-button-outline" href="<?= $panel ?>">Mój panel →</a>
            <?php else: ?>
                <a class="ssb-button ssb-button-outline" href="login.php">Zaloguj się</a>
                <a class="ssb-button ssb-button-light" href="register.php">Załóż konto</a>
            <?php endif; ?>
        </div>
    </header>
    <main id="home">
        <section class="hero">
            <div class="hero-art"><img src="assets/images/guitar-mural.webp" alt="Czarno-biała ilustracja gitary elektrycznej i wzmacniacza"></div>
            <div class="hero-copy">
                <p class="ssb-kicker">Independent barber culture / 01</p>
                <h1><span>SHARP</span><span>SOCIETY</span></h1>
                <p class="ssb-kicker">B A R B E R</p>
                <p class="tagline">STAY SHARP.<br>STAY LOUD.</p>
                <p>Precyzja, charakter i styl w rytmie rocka.</p>
                <div class="hero-actions">
                    <a class="ssb-button ssb-button-light" href="<?= $booking ?>"><?= isLoggedIn() && getUserRole() !== 'client' ? 'Przejdź do panelu' : 'Zarezerwuj wizytę' ?> →</a>
                    <a class="ssb-button ssb-button-outline" href="#services">Poznaj usługi</a>
                </div>
            </div>
        </section>
        <section class="landing-section" id="services">
            <p class="ssb-kicker">02 / Oferta</p>
            <h2 class="ssb-poster-title">Nasze usługi</h2>
            <div class="service-cards">
                <article class="service-card"><img src="assets/icons/scissors.svg" alt=""><h3>Strzyżenie</h3><p>Klasyczne cięcia i nowoczesne cieniowanie.</p></article>
                <article class="service-card"><img src="assets/icons/razor.svg" alt=""><h3>Broda</h3><p>Trymowanie, kontury i pielęgnacja.</p></article>
                <article class="service-card"><img src="assets/icons/clipper.svg" alt=""><h3>Pakiety</h3><p>Kompleksowe połączenie strzyżenia i stylizacji.</p></article>
            </div>
            <p>Aktualne usługi, ceny i dostępne terminy znajdziesz w panelu klienta po zalogowaniu.</p>
            <a class="ssb-button ssb-button-light" href="<?= $booking ?>">Przejdź do panelu →</a>
        </section>
        <section class="landing-section" id="about">
            <p class="ssb-kicker">03 / O nas</p><h2 class="ssb-poster-title">Nie tylko fryzura.</h2>
            <p>Sharp Society Barber łączy precyzję męskiego fryzjerstwa z niezależnym charakterem kultury rockowej. Wybierz usługę, barbera i termin, który Ci odpowiada.</p>
        </section>
        <section class="landing-section" id="contact">
            <p class="ssb-kicker">04 / Kontakt</p><h2 class="ssb-poster-title">Do zobaczenia.</h2>
            <p>Sharp Society Barber to projekt demonstracyjny systemu rezerwacji. Dane kontaktowe i adres salonu nie zostały jeszcze skonfigurowane.</p>
        </section>
    </main>
    <footer class="ssb-footer"><span>SHARP SOCIETY BARBER</span><span>Projekt semestralny • Stay sharp. Stay loud.</span></footer>
</body>
</html>
