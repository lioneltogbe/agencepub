<?php
session_start();
$pdo=include 'connexion.php';
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: connexionadmin.php");
    exit();
}

// Vérifier si l'ID de l'article est spécifié
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$article_id = $_GET['id'];


    
    // Récupérer l'article pour supprimer son image
    $stmt = $pdo->prepare("SELECT image FROM articles WHERE id = ?");
    $stmt->execute([$article_id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($article && !empty($article['image'])) {
        $uploadDir = '../images/';
        if (file_exists($uploadDir . $article['image'])) {
            unlink($uploadDir . $article['image']);
        }
    }
    
    // Supprimer l'article de la base de données
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$article_id]);
    
    // Rediriger vers le dashboard avec un message de succès
    header("Location: dashboard.php?delete_success=1");
    exit();
    

?>