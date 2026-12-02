<?php
session_start();
if (!isset($_SESSION['utente'])) {
    header('Location: login.php');
    exit;
}
require_once 'db.php';
require_once 'Pilota.php';

// Elimina
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['elimina_id'])) {
    $id = filter_input(INPUT_POST, 'elimina_id', FILTER_VALIDATE_INT);
    if ($id) {
        $pdo->prepare("DELETE FROM piloti WHERE id = :id")->execute([':id' => $id]);
    }
    header('Location: gestisci.php');
    exit;
}

// Modifica - salva
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifica_id'])) {
    $id          = filter_input(INPUT_POST, 'modifica_id', FILTER_VALIDATE_INT);
    $nome        = trim($_POST['nome'] ?? '');
    $cognome     = trim($_POST['cognome'] ?? '');
    $nazionalita = trim($_POST['nazionalita'] ?? '');
    $anno        = filter_input(INPUT_POST, 'anno_nascita', FILTER_VALIDATE_INT);
    $scuderia    = trim($_POST['scuderia'] ?? '');

    if ($id && $nome && $cognome && $nazionalita && $anno && $scuderia) {
        $stmt = $pdo->prepare("UPDATE piloti SET nome=:nome, cognome=:cognome, 
            nazionalita=:nazionalita, anno_nascita=:anno, scuderia=:scuderia 
            WHERE id=:id");
        $stmt->execute([
            ':nome'        => $nome,
            ':cognome'     => $cognome,
            ':nazionalita' => $nazionalita,
            ':anno'        => $anno,
            ':scuderia'    => $scuderia,
            ':id'          => $id
        ]);
    }
    header('Location: gestisci.php');
    exit;
}

// Recupera pilota da modificare (se cliccato "Modifica")
$pilotaDaModificare = null;
if (isset($_GET['modifica']) && filter_var($_GET['modifica'], FILTER_VALIDATE_INT)) {
    $stmt = $pdo->prepare("SELECT * FROM piloti WHERE id = :id");
    $stmt->execute([':id' => $_GET['modifica']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) $pilotaDaModificare = new Pilota($row);
}

// Lista tutti i piloti
$stmt = $pdo->query("SELECT * FROM piloti ORDER BY cognome ASC");
$piloti = array_map(fn($row) => new Pilota($row), $stmt->fetchAll(PDO::FETCH_ASSOC));

// Scuderie per il select
$scuderie = $pdo->query("SELECT * FROM scuderie ORDER BY nome ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>F1 Community - Gestione Piloti</title>
    <style>
        .btn-elimina { background-color: #e10600; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; }
        .btn-elimina:hover { background-color: #b30000; }
        .btn-modifica { background-color: #f0a500; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; }
        .btn-modifica:hover { background-color: #c47f00; }
        .form-modifica { background: #f9f9f9; border: 1px solid #ddd; padding: 20px; margin-bottom: 30px; border-radius: 6px; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<h1>Gestione Piloti</h1>

<!-- FORM MODIFICA (compare solo se hai cliccato Modifica) -->
<?php if ($pilotaDaModificare): ?>
    <div class="form-modifica">
        <h2>Modifica: <?php echo htmlspecialchars($pilotaDaModificare->nomeCompleto()); ?></h2>
        <form method="POST" action="gestisci.php">
            <input type="hidden" name="modifica_id" value="<?php echo $pilotaDaModificare->id; ?>">

            <label>Nome:</label><br>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($pilotaDaModificare->nome); ?>" required><br><br>

            <label>Cognome:</label><br>
            <input type="text" name="cognome" value="<?php echo htmlspecialchars($pilotaDaModificare->cognome); ?>" required><br><br>

            <label>Nazionalità:</label><br>
            <input type="text" name="nazionalita" value="<?php echo htmlspecialchars($pilotaDaModificare->nazionalita); ?>" required><br><br>

            <label>Anno di Nascita:</label><br>
            <input type="number" name="anno_nascita" value="<?php echo $pilotaDaModificare->anno_nascita; ?>" min="1950" max="2010" required><br><br>

            <label>Scuderia:</label><br>
            <select name="scuderia" required>
                <?php foreach ($scuderie as $s): ?>
                    <option value="<?php echo htmlspecialchars($s['nome']); ?>"
                        <?php echo $s['nome'] === $pilotaDaModificare->scuderia ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($s['nome']); ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit">💾 Salva modifiche</button>
            <a href="gestisci.php"><button type="button">Annulla</button></a>
        </form>
    </div>
<?php endif; ?>

<!-- TABELLA PILOTI -->
<?php if (count($piloti) > 0): ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>ID</th>
                <th>Nome</th>
                <th>Cognome</th>
                <th>Nazionalità</th>
                <th>Anno</th>
                <th>Scuderia</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($piloti as $pilota): ?>
                <tr>
                    <td><?php echo $pilota->id; ?></td>
                    <td><?php echo htmlspecialchars($pilota->nome); ?></td>
                    <td><?php echo htmlspecialchars($pilota->cognome); ?></td>
                    <td><?php echo htmlspecialchars($pilota->nazionalita); ?></td>
                    <td><?php echo $pilota->anno_nascita; ?></td>
                    <td><?php echo htmlspecialchars($pilota->scuderia); ?></td>
                    <td>
                        <!-- Modifica -->
                        <a href="gestisci.php?modifica=<?php echo $pilota->id; ?>">
                            <button class="btn-modifica">✏️ Modifica</button>
                        </a>
                        <!-- Elimina -->
                        <form method="POST" action="gestisci.php" style="display:inline;"
                              onsubmit="return confirm('Eliminare <?php echo htmlspecialchars($pilota->nomeCompleto()); ?>?');">
                            <input type="hidden" name="elimina_id" value="<?php echo $pilota->id; ?>">
                            <button type="submit" class="btn-elimina">🗑️ Elimina</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Nessun pilota nel database.</p>
<?php endif; ?>

</body>
</html>