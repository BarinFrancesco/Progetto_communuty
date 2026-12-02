<?php
require_once 'db.php';

// Gestisce la richiesta di eliminazione
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM piloti WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
    header('Location: elimina.php');
    exit;
}

// Recupera tutti i piloti
$piloti = $pdo->query("SELECT * FROM piloti ORDER BY cognome ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>F1 Community - Elimina Pilota</title>
    <style>
        .btn-elimina {
            background-color: #e10600;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        .btn-elimina:hover {
            background-color: #b30000;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <h1>Elimina Piloti</h1>

    <a href="inserisci.php">← Torna all'inserimento</a>

    <br><br>

    <?php if (count($piloti) > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Cognome</th>
                    <th>Nazionalità</th>
                    <th>Anno di Nascita</th>
                    <th>Scuderia</th>
                    <th>Azione</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($piloti as $pilota): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pilota['id']); ?></td>
                        <td><?php echo htmlspecialchars($pilota['nome']); ?></td>
                        <td><?php echo htmlspecialchars($pilota['cognome']); ?></td>
                        <td><?php echo htmlspecialchars($pilota['nazionalita']); ?></td>
                        <td><?php echo htmlspecialchars($pilota['anno_nascita']); ?></td>
                        <td><?php echo htmlspecialchars($pilota['scuderia']); ?></td>
                        <td>
                            <form method="POST" action="elimina.php"
                                  onsubmit="return confirm('Sei sicuro di voler eliminare <?php echo htmlspecialchars($pilota['nome'] . ' ' . $pilota['cognome']); ?>?');">
                                <input type="hidden" name="id" value="<?php echo $pilota['id']; ?>">
                                <button type="submit" class="btn-elimina">Elimina</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nessun pilota presente nel database.</p>
    <?php endif; ?>

</body>
</html>