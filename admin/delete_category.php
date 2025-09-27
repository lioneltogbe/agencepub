<?php
session_start();
$pdo=include 'connexion.php';
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: connexionadmin.php");
    exit();
}

// Vérifier si l'ID de la categorie est spécifié
if (!isset($_GET['id'])) {
    header("Location: categories.php");
    exit();
}

$category_id = $_GET['id'];




      
    // Supprimer la categorie de la base de données
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    
    // Rediriger vers categories avec un message de succès
    header("Location: categories.php?delete_success=1");
    exit();
    

?>