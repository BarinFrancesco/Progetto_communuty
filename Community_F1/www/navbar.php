<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<nav style="background-color: #e10600; padding: 12px; margin-bottom: 20px;">
    <a href="index.php" style="color: white; font-weight: bold; margin-right: 20px; text-decoration: none;">Lista Piloti</a>

    <?php if (isset($_SESSION['utente'])): ?>
        <a href="inserisci.php" style="color: white; font-weight: bold; margin-right: 20px; text-decoration: none;">Aggiungi Pilota</a>
        <a href="gestisci.php" style="color: white; font-weight: bold; margin-right: 20px; text-decoration: none;">Gestisci Piloti</a>
        <span style="color: white; margin-right: 20px;">👤 <?php echo htmlspecialchars($_SESSION['utente']); ?></span>
        <a href="logout.php" style="color: white; font-weight: bold; text-decoration: none;">Logout</a>
    <?php else: ?>
        <a href="login.php" style="color: white; font-weight: bold; margin-right: 20px; text-decoration: none;">Login</a>
        <a href="registrazione.php" style="color: white; font-weight: bold; text-decoration: none;">Registrati</a>
    <?php endif; ?>
</nav>