<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
check_logged_in();
verify_csrf();

$utente_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Rentals the user can file a claim for: the ones they rented and the ones of their own vehicles.
$stmt = $pdo->prepare("
    SELECT n.id_noleggio, n.data_inizio, n.data_fine, v.targa, v.marca, v.modello
    FROM noleggio n
    JOIN veicolo v ON n.targa = v.targa
    JOIN inserzione i ON v.id_inserzione = i.id_inserzione
    WHERE n.id_utente = ? OR i.id_utente = ?
    ORDER BY n.data_inizio DESC
");
$stmt->execute([$utente_id, $utente_id]);
$noleggi = $stmt->fetchAll(PDO::FETCH_ASSOC);
$noleggi_by_id = array_column($noleggi, null, 'id_noleggio');

// Aggiunta sinistro
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_sinistro'])) {
    $id_noleggio = (int) ($_POST['id_noleggio'] ?? 0);
    $data = $_POST['data'] ?? '';
    $descrizione = trim($_POST['descrizione'] ?? '');
    $costo = $_POST['costo'] ?? '';
    $data_valida = DateTime::createFromFormat('Y-m-d', $data) !== false;

    if (!isset($noleggi_by_id[$id_noleggio])) {
        $error = "Seleziona uno dei tuoi noleggi.";
    } elseif (!$data_valida || $descrizione === '' || !is_numeric($costo) || $costo < 0) {
        $error = "Compila tutti i campi correttamente.";
    } elseif ($data < $noleggi_by_id[$id_noleggio]['data_inizio'] || $data > $noleggi_by_id[$id_noleggio]['data_fine']) {
        $error = "La data del sinistro deve cadere nel periodo del noleggio.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO sinistro (data, descrizione, costo, id_noleggio) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data, $descrizione, $costo, $id_noleggio]);
        $success = "Sinistro registrato.";
    }
}

// Recupera i sinistri dei noleggi visibili all'utente
$sinistri = [];
if ($noleggi_by_id) {
    $placeholders = implode(',', array_fill(0, count($noleggi_by_id), '?'));
    $stmt = $pdo->prepare("
        SELECT s.*, v.targa, v.marca, v.modello
        FROM sinistro s
        JOIN noleggio n ON s.id_noleggio = n.id_noleggio
        JOIN veicolo v ON n.targa = v.targa
        WHERE s.id_noleggio IN ($placeholders)
        ORDER BY s.data DESC
    ");
    $stmt->execute(array_keys($noleggi_by_id));
    $sinistri = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Sinistri</title>
    <link rel="stylesheet" href="../assets/styles.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h2, h3 {
            color: #333;
        }

        form {
            margin-bottom: 30px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: #f9f9f9;
            max-width: 500px;
        }

        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin: 6px 0 12px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #1e90ff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #005bb5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        a {
            text-decoration: none;
            color: #007BFF;
        }

        a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>
    <h2>Gestione Sinistri</h2>

    <h3>Aggiungi Nuovo Sinistro</h3>
    <?php if ($error): ?><p style="color: red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if ($success): ?><p style="color: green;"><?= htmlspecialchars($success) ?></p><?php endif; ?>
    <?php if (!$noleggi): ?>
        <p>Non hai noleggi per cui registrare un sinistro.</p>
    <?php else: ?>
    <form method="post">
        <?= csrf_field() ?>
        <label for="id_noleggio">Noleggio:</label>
        <select name="id_noleggio" id="id_noleggio" required>
            <?php foreach ($noleggi as $n): ?>
                <option value="<?= (int) $n['id_noleggio'] ?>">
                    <?= htmlspecialchars($n['marca'] . ' ' . $n['modello'] . ' (' . $n['targa'] . '), ' . $n['data_inizio'] . ' / ' . $n['data_fine']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="data">Data:</label>
        <input type="date" name="data" id="data" required>

        <label for="descrizione">Descrizione:</label>
        <textarea name="descrizione" id="descrizione" required></textarea>

        <label for="costo">Costo (€):</label>
        <input type="number" step="0.01" name="costo" id="costo" required>

        <button type="submit" name="add_sinistro">Aggiungi Sinistro</button>
    </form>
    <?php endif; ?>

    <h3>Elenco Sinistri</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Veicolo</th>
                <th>Data</th>
                <th>Descrizione</th>
                <th>Costo (€)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($sinistri) > 0): ?>
                <?php foreach ($sinistri as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['id_sinistro']) ?></td>
                        <td><?= htmlspecialchars($s['marca'] . ' ' . $s['modello'] . ' (' . $s['targa'] . ')') ?></td>
                        <td><?= htmlspecialchars($s['data']) ?></td>
                        <td><?= htmlspecialchars($s['descrizione']) ?></td>
                        <td><?= number_format($s['costo'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">Nessun sinistro registrato.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p><a href="profile.php">&larr; Torna al Profilo</a></p>
</body>
</html>
