<?php
require_once "config/database.php";

$status=$_GET["status"] ??"";
$pdo=dBconnexion();

try { 
if (!empty($status)) {
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE status = ? ORDER BY FIELD(priority, 'haute', 'moyenne', 'basse'), created_at DESC");
    $stmt->execute([$status]);
} else {
    $stmt = $pdo->query("SELECT * FROM tasks ORDER BY due_date ASC");
}

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion ou requête : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une tache</title>
    <link rel="stylesheet" href="my_task.css">
</head>
<body>
    <header>
        <h1>Mes taches</h1>
        <form method="get">
            <label for="status">Status</label>
            <select name="status" id="status" onchange="this.form.submit()">
                <option value="a faire" <?= ($status == 'a faire') ? 'selected' : '' ?>>A faire</option>
                <option value="en cours" <?= ($status == 'en cours') ? 'selected' : '' ?>>En cours</option>
                <option value="terminée" <?= ($status == 'terminée') ? 'selected' : '' ?>>Terminée</option>
            </select>
        </form>
        <a href="create_task.php">Créer une tache</a>
        <!-- <a href="a_faire.php"> A faire</a>
        <a href="terminée.php">Terminée</a> -->
    </header>
    <main>
        <?php if (empty($tasks)) {  ?>
            <p>Pas de taches pour le moment</p>
        <?php 
        } else {  ?>
        <?php foreach ($tasks as $task) {  ?>
    <div class="task">
        <h3><?= htmlspecialchars($task['title']) ?></h3>
        <p><?= nl2br(htmlspecialchars($task['description'])) ?></p>
        <a href="modif.php?id=<?= $task['id'] ?>">Edit</a>
        <a href="delete.php?id=<?= $task['id'] ?>" onclick="return confirm('Etes vous sur ?');">Supprimée</a>
        <p><strong>Status:</strong> <?= htmlspecialchars($task['status']) ?></p>


        <p>
          <strong>Priorité:</strong> 
          <span class="priority-<?= htmlspecialchars($task['priority']) ?>">
            <?= ucfirst(htmlspecialchars($task['priority'])) ?>
          </span>
        </p>

        <?php if (!empty($task['due_date'])) {  ?>
            <p><strong>Échéance:</strong> <?= htmlspecialchars($task['due_date']) ?></p>
        <?php }} }?>
        <hr>
    </div>
    </main>
</body>
</html>