<?php

// Zmiana hasła z walidacją i weryfikacją obecnego hasła.

require_once '../config/database.php';
require_once '../includes/auth.php';

requireLogin();
refreshUserSession($pdo);

// Komunikaty zmiany hasła.
$errors = [];
$success = '';
$userId = getUserId();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$stmt = $pdo->prepare(
    'SELECT password FROM users WHERE id = ? LIMIT 1'
);

$stmt->execute([$userId]);

$user = $stmt->fetch();

if($user === false) {
    http_response_code(404);
    exit('Nie znaleziono użytkownika.');
}

$currentPasswordHash = $user['password'];

// Obsługa żądania formularza i walidacja danych.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !is_string($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Nieprawidłowy token formularza.');
    }

    $oldPassword = is_string($_POST['old_password'] ?? null)
        ? $_POST['old_password']
        : '';

    $newPassword = is_string($_POST['new_password'] ?? null)
        ? $_POST['new_password']
        : '';

    $confirmPassword = is_string($_POST['confirm_password'] ?? null)
        ? $_POST['confirm_password']
        : '';
    
    if (
        $oldPassword === '' ||
        $newPassword === '' ||
        $confirmPassword === ''
    ) {
        $errors[] = 'Wypełnij wszystkie wymagane pola.';
    }

    if (
        $oldPassword !== '' &&
        !password_verify($oldPassword, $currentPasswordHash)
    ) {
        $errors[] = 'Aktualne hasło jest nieprawidłowe.';
    }

    if ($newPassword !== $confirmPassword) {
        $errors[] = 'Podane hasła nie są takie same.';
    }

    if (
        $newPassword !== '' &&
        password_verify($newPassword, $currentPasswordHash)
    ) {
        $errors[] = 'Nowe hasło musi różnić się od aktualnego.';
    }

    if (!preg_match('//u', $newPassword)) {
        $errors[] = 'Hasło zawiera nieprawidłowe znaki.';
    } else {

        $characterCount = preg_match_all('/./us', $newPassword);

        if (
            strlen($newPassword) > 72 || 
            $characterCount > 64
        ) {
            $errors[] = 'Hasło jest zbyt długie.';
        }

        if ($characterCount < 8) {
            $errors[] = 'Hasło musi mieć co najmniej 8 znaków.';
        }

        if (!preg_match('/\p{Ll}/u', $newPassword)) {
            $errors[] = 'Hasło musi zawierać małą literę.';
        }

        if (!preg_match('/\p{Lu}/u', $newPassword)) {
            $errors[] = 'Hasło musi zawierać wielką literę';
        }

        if (!preg_match('/\p{N}/u', $newPassword)) {
            $errors[] = 'Hasło musi zawierać cyfrę.';
        }

        if (!preg_match('/[^\p{L}\p{N}\s]/u', $newPassword)) {
            $errors[] = 'Hasło musi zawierać znak specjalny (!, @, #, $, %...).';
        }
    }

    if (empty($errors)) {
        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            'UPDATE users SET password = ? WHERE id = ? AND password = ?'
        );

        $stmt->execute([
            $newPasswordHash,
            $userId,
            $currentPasswordHash
        ]);

        if ($stmt->rowCount() === 1) {
            $success = 'Hasło zostało zmienione pomyślnie.';
        } else {
            $errors[] = 'Nie udało się zmienić hasła. Spróbuj ponownie.';
        }
    }


}
?>

<!-- Widok strony: Zmiana hasła z walidacją i weryfikacją obecnego hasła -->
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zmiana Hasła</title>
    <link rel="stylesheet" href="css/style-public-chgpasswd.css">
    <link rel="stylesheet" href="css/style-variables.css">
    <link rel="stylesheet" href="css/style-base.css">
    <link rel="stylesheet" href="css/style-components.css">
    <link rel="stylesheet" href="css/style-layout.css">
    <link rel="stylesheet" href="css/style-public-auth.css">
</head>
<body class="ssb ssb-auth">
    
    <!-- Zawartość główna panelu. -->
    
    <main class="container">
    <a class="ssb-brand" href="index.php">SHARP SOCIETY<small>BARBER</small></a>

        <h1>Zmiana hasła</h1>

        <?php foreach ($errors as $error): ?>
            <p class="message-error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endforeach; ?>

        <?php if ($success !== ''): ?>
            <p class="message-success">
                <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="old_password">Aktualne hasło:</label>
            <input
                type="password"
                id="old_password"
                name="old_password"
                required
                autocomplete="current-password"
            >

            <label for="new_password">Nowe hasło:</label>
            <input
                type="password"
                id="new_password"
                name="new_password"
                required
                maxlength="64"
                autocomplete="new-password"
                aria-describedby="password-requirements"
            >
            <ul  id="password-requirements" class="requirements">
                <li data-rule="length">Co najmniej 8 znaków</li>
                <li data-rule="lower">Co najmniej jedna mała litera</li>
                <li data-rule="upper">Co najmniej jedna wielka litera</li>
                <li data-rule="digit">Co najmniej jedna cyfra</li>
                <li data-rule="special">Co najmniej jeden znak specjalny (!, @, #, $, %...)</li>
            </ul>

            <label for="confirm_password">Powtórz nowe hasło:</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                required
                autocomplete="new-password"
                aria-describedby="password-match"
            >
            <p id="password-match" class="password-match" aria-live="polite">
                ● Hasła muszą być identyczne
            </p>

            <button type="submit">Zmień hasło</button>

        </form>
        
        <a href="profile.php" class="back-link">Powrót do profilu</a>
        
    </main>

<script src="js/script-public-chgpasswd.js" defer></script>

    <aside class="auth-art" aria-hidden="true"><img src="assets/images/guitar-mural.webp" alt=""></aside>
</body>
</html>

