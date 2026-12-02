<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['utente'])) {//isset controlla che la variabile non sia null
    header('Location: index.php');
    exit;
}

$errore = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $conferma = $_POST['conferma'] ?? '';

    if (empty($username) || empty($password) || empty($conferma)) {
        $errore = "Compila tutti i campi.";
    } elseif ($password !== $conferma) {
        $errore = "Le password non coincidono.";
    } else {
        // Controlla se username esiste già
        $stmt = $pdo->prepare("SELECT id FROM utenti WHERE username = :username");
        $stmt->execute([':username' => $username]);

        if ($stmt->fetch()) {
            $errore = "Username già in uso, scegline un altro.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utenti (username, password) VALUES (:username, :password)");
            $stmt->execute([':username' => $username, ':password' => $hash]);

            $_SESSION['utente'] = $username;
            header('Location: index.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>F1 Community - Registrazione</title>
</head>
<body>

<?php include 'navbar.php'; ?>

<h1>Registrazione</h1>

<?php if ($errore): ?>
    <p style="color: red;"><?php echo htmlspecialchars($errore); ?></p>
<?php endif; ?>

<form method="POST" action="registrazione.php">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Conferma Password:</label><br>
    <input type="password" name="conferma" required><br><br>

    <button type="submit">Registrati</button>
</form>

<p>Hai già un account? <a href="login.php">Accedi</a></p>

</body>
</html>