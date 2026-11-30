<?php
// Nawigacja administratora: moduły, profil i bezpieczne wylogowanie.
?>
<nav class="admin-nav">
    <a href="index.php" <?= basename($_SERVER['SCRIPT_NAME']) === 'index.php' ? 'aria-current="page"' : '' ?>>Panel administratora</a>
    <a href="categories.php" <?= basename($_SERVER['SCRIPT_NAME']) === 'categories.php' ? 'aria-current="page"' : '' ?>>Kategorie</a>
    <a href="services.php" <?= basename($_SERVER['SCRIPT_NAME']) === 'services.php' ? 'aria-current="page"' : '' ?>>Usługi</a>
    <a href="employees.php" <?= basename($_SERVER['SCRIPT_NAME']) === 'employees.php' ? 'aria-current="page"' : '' ?>>Pracownicy</a>
    <a href="employee-services.php" <?= basename($_SERVER['SCRIPT_NAME']) === 'employee-services.php' ? 'aria-current="page"' : '' ?>>Usługi pracowników</a>
    <a href="availability.php" <?= basename($_SERVER['SCRIPT_NAME']) === 'availability.php' ? 'aria-current="page"' : '' ?>>Dostępność</a>
    <a href="reservations.php" <?= basename($_SERVER['SCRIPT_NAME']) === 'reservations.php' ? 'aria-current="page"' : '' ?>>Rezerwacje</a>
    <a href="users.php" <?= basename($_SERVER['SCRIPT_NAME']) === 'users.php' ? 'aria-current="page"' : '' ?>>Użytkownicy</a>
    <a href="../profile.php">Mój profil</a>
    <form action="../logout.php" method="POST" class="admin-logout-form">
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="admin-logout-button">Wyloguj</button>
    </form>
</nav>
