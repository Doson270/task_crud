<?php
require_once "config/database.php";
$errorsmessages = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $priority = htmlspecialchars(trim($_POST["priority"] ?? ""));
    $description = htmlspecialchars(trim($_POST["description"] ?? ""));
    $title = htmlspecialchars(trim($_POST["title"] ?? ""));
    $status = htmlspecialchars(trim($_POST["status"] ?? ""));

if (empty($priority) && empty($description) && empty($title)) {
    $errorsmessages[] = "veuillez remplir tous les éléments";
}
if ($priority !== "haute" && $priority !== "moyenne" && $priority !== "basse") {
    $errorsmessages[] = "Veuillez remplir tous les éléments";

}
if (empty($status)) {
    $errorsmessages[] = "Veuillez selectionner un status";
}else {
    $pdo = dbConnexion();
    $insertUsers = $pdo->prepare("INSERT INTO tasks (title, description, status, priority) VALUES (?,?,?,?)" );
    $insertUsers->execute([$title,$description ,$status ,$priority]);
}
header("location: my_tasks.php");
exit;

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mes Tâches - Priorités</title>
  <link rel="stylesheet" href="create.css">
</head>
<body>
    <header>
        <H2>Créer une tache</H2>
    </header>
    <main>
        <div class="container">
            <a href="my_tasks.php">Voir mes taches</a>
            <form action="" method="POST">
                <input type="text" id="title" name="title" placeholder="title">
                <input type="text" id="description" name="description" placeholder="description">
                <select id="status" name="status" placeholder="status">
                    <option value="à faire">A faire</option>
                    <option value="en cours">En cours</option>
                    <option value="terminée">Terminée</option>
                </select>
                <select id="priority" name="priority" placeholder="priority">
                    <option value="haute">Haute</option>
                    <option value="moyenne">Moyenne</option>
                    <option value="basse">Basse</option>
                </select>
                
                <input type="submit" value="envoyer">
            </form>
        </div>
</main>
</body>
</html>
