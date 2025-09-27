<?php
// Vérification de l'administration
session_start();
$pdo=include 'connexion.php';
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: connexionadmin.php");
    exit();
}

// Connexion à la base de données
$host = '127.0.0.1:3306';
$dbname = 'articlesdb';
$username = 'root';
$password = '';

 $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Valider un commentaire
if (isset($_GET['valider'])) {
    $id = $_GET['valider'];
    $stmt = $pdo->prepare("UPDATE commentaires SET est_valide = TRUE WHERE id = ?");
    $stmt->execute([$id]);
}

// Supprimer un commentaire
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM commentaires WHERE id = ?");
    $stmt->execute([$id]);
}

// Récupérer tous les commentaires non validés
$stmt = $pdo->query("
    SELECT c.*, a.titre as article_titre 
    FROM commentaires c 
    JOIN articles a ON c.article_id = a.id 
    WHERE c.est_valide = FALSE 
    ORDER BY c.date_creation DESC
");
$commentaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commentaires - VOXAFRO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .admin-header {
            background: linear-gradient(to right, #004a99, #007bff);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-title {
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        .admin-nav {
            background-color: #e9ecef;
            padding: 15px 20px;
            display: flex;
            gap: 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .admin-nav a {
            color: #495057;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        .admin-nav a:hover, .admin-nav a.active {
            background-color: #007bff;
            color: white;
        }
        
        .admin-content {
            padding: 30px;
        }
        
        .comment-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .comment-table th {
            background-color: #e9ecef;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        .comment-table td {
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: top;
        }
        
        .comment-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .comment-table tr:hover {
            background-color: #e9ecef;
        }
        
        .comment-content {
            max-width: 400px;
            word-wrap: break-word;
        }
        
        .action-btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            margin-right: 5px;
        }
        
        .validate-btn {
            background-color: #28a745;
            color: white;
        }
        
        .validate-btn:hover {
            background-color: #218838;
        }
        
        .delete-btn {
            background-color: #dc3545;
            color: white;
        }
        
        .delete-btn:hover {
            background-color: #bd2130;
        }
        
        .date-cell {
            white-space: nowrap;
            color: #6c757d;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        @media (max-width: 768px) {
            .comment-table {
                display: block;
                overflow-x: auto;
            }
            
            .admin-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .admin-nav {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">

        <div class="admin-header">
            <h1 class="admin-title"><i class="fas fa-comments"></i> Gestion des Commentaires</h1>
            <a href="../index.php" style="color: white; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Retour au site
            </a>
        </div>
        
       
        
        <div class="admin-content">
            <?php if (count($commentaires) > 0): ?>
            <h2>Commentaires en attente de validation</h2>
            <table class="comment-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Article</th>
                        <th>Auteur</th>
                        <th>Commentaire</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commentaires as $commentaire): ?>
                    <tr>
                        <td><?= $commentaire['id'] ?></td>
                        <td><?= htmlspecialchars($commentaire['article_titre']) ?></td>
                        <td><?= htmlspecialchars($commentaire['auteur']) ?><br><?= htmlspecialchars($commentaire['email']) ?></td>
                        <td class="comment-content"><?= nl2br(htmlspecialchars($commentaire['contenu'])) ?></td>
                        <td class="date-cell"><?= date('d/m/Y H:i', strtotime($commentaire['date_creation'])) ?></td>
                        <td>
                            <a href="?valider=<?= $commentaire['id'] ?>" class="action-btn validate-btn">Valider</a>
                            <a href="?supprimer=<?= $commentaire['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce commentaire?')">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <h3>Aucun commentaire en attente</h3>
                <p>Tous les commentaires ont été validés.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Confirmation pour la suppression
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>