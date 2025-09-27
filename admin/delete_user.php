<?php
session_start();
$pdo=include 'connexion.php';
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: connexionadmin.php");
    exit();
}

// Vérifier si l'ID de l'utilisateur est spécifié
if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$user_id = $_GET['id'];


      
    // Supprimer l'utilisateur de la base de données
    $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $stmt->execute([$user_id]);
    
    // Rediriger vers les utlisateurs avec un message de succès
    header("Location: users.php?delete_success=1");
    exit();
    

?>