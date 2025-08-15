<?php
require_once "config/database.php";

$id = $_GET["id"] ?? null;
$pdo = dbConnexion();

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$task = $stmt->fetch();

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $priority = !empty($_POST["priority"]) ? htmlspecialchars(trim($_POST["priority"] )) : $task["priority"];
    $description = !empty($_POST["description"]) ? htmlspecialchars(trim($_POST["description"] )) : $task["description"];
    $title = !empty($_POST["title"]) ? htmlspecialchars(trim($_POST["title"] )) : $task["title"];
    $status = !empty($_POST["status"]) ? htmlspecialchars(trim($_POST["status"] )) : $task["status"];

    try {
        $sql = "UPDATE tasks SET title = ?, description = ?,status = ?, priority = ?  WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $description, $status, $priority, $id]);

        header("Location: my_tasks.php");
        exit;
    } catch (PDOException $e) {
        $errors[] = "erreur :".$e->getMessage();
    }
}
?>
<link rel="stylesheet" href="modif.css">
<header>
    <h1>Modifier ma tache</h1>
</header>
<form method="post">
<input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>">
<textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea>
<label for="status">Status</label>
<select name="status">
    <option value="a faire" <?= $task['status'] == "a faire" ? 'selected' : '' ?>>A faire</option>
    <option value="en cours" <?= $task['status'] == "en cours" ? 'selected' : '' ?>>En cours</option>
    <option value="terminée" <?= $task['status'] == "terminée" ? 'selected' : '' ?>>Terminée</option>
</select>
<label for="priority">Priorité</label>
<select name="priority">
    <option value="basse" <?= $task['priority'] == "basse" ? 'selected' : '' ?>>Basse</option>
    <option value="moyenne" <?= $task['priority'] == "moyenne" ? 'selected' : '' ?>>Moyenne</option>
    <option value="haute" <?= $task['priority'] == "haute" ? 'selected' : '' ?>>Haute</option>
</select>
<input type="submit" value="envoyer">
</form>
