<?php
require_once "config/database.php";

$pdo = dBconnexion();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: my_tasks.php?message=deleted");
        exit;
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
} else {
    header("Location: my_tasks.php?error=invalid_id");
    exit;
}
