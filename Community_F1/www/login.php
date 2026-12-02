<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['utente'])) {
    header('Location: index.php');
    exit;
}

$errore = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM utenti WHERE username = :username");
    $stmt->execute([':username' => $username]);
    $utente = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($utente && password_verify($password, $utente['password'])) {
        $_SESSION['utente'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $errore = "Username o password errati.";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>F1 Community - Login</title>
</head>
<body>

<?php include 'navbar.php'; ?>

<h1>Login</h1>

<?php if ($errore): ?>
    <p style="color: red;"><?php echo htmlspecialchars($errore); ?></p>
<?php endif; ?>

<form method="POST" action="login.php">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Accedi</button>
</form>

<p>Non hai un account? <a href="registrazione.php">Registrati</a></p>

</body>
</html>