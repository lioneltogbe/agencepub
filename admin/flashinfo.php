<?php
session_start();
$pdo=include 'connexion.php';
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: connexionadmin.php");
    exit();
}


$users = [];
$error_message = '';
$success_message = '';

// Récupérer les messages depuis l'URL
if (isset($_GET['error'])) {
    $error_message = urldecode($_GET['error']);
}

if (isset($_GET['success'])) {
    $success_message = urldecode($_GET['success']);
}


    // Ajouter un nouveau flash info
        if (isset($_POST['ajouter'])) {
            $titre = $_POST['titre'];
            $stmt = $pdo->prepare("INSERT INTO flashinfo (titre) VALUES (?)");
            $stmt->execute([$titre]);
    }

    // Récupérer tous les flash infos
$stmt = $pdo->query("SELECT * FROM flashinfo ORDER BY date_creation DESC");
$allInfos = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Flash Infos</title>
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
        
        .admin-content {
            padding: 30px;
        }
        
        .add-form {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .form-input {
            flex: 1;
            min-width: 300px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .form-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .form-btn:hover {
            background-color: #218838;
        }
        
        .flash-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .flash-table th {
            background-color: #e9ecef;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        .flash-table td {
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: top;
        }
        
        .flash-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .flash-table tr:hover {
            background-color: #e9ecef;
        }
        
        .status-active {
            color: #28a745;
            font-weight: 600;
        }
        
        .status-inactive {
            color: #dc3545;
            font-weight: 600;
        }
        
        .action-btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .toggle-btn {
            background-color: #007bff;
            color: white;
        }
        
        .toggle-btn:hover {
            background-color: #0056b3;
        }
        
        .delete-btn {
            background-color: #dc3545;
            color: white;
            margin-left: 8px;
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
            .add-form {
                flex-direction: column;
                align-items: stretch;
            }
            
            .form-input {
                min-width: auto;
            }
            
            .flash-table {
                display: block;
                overflow-x: auto;
            }
            
            .admin-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
   <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title"><i class="fas fa-bolt"></i> Gestion des Flash Infos</h1>
            <a href="../index.php" style="color: white; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Retour au site
            </a>
        </div>
        
        <div class="admin-content">
            <form method="POST" class="add-form">
                <input type="text" name="titre" class="form-input" placeholder="Saisir un nouveau flash info..." required>
                <button type="submit" name="ajouter" class="form-btn">
                    <i class="fas fa-plus"></i> Ajouter
                </button>
            </form>
            
            <?php if (count($allInfos) > 0): ?>
            <table class="flash-table" id="tableflash">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allInfos as $info): ?>
                    <tr>
                        <td><?= $info['id'] ?></td>
                        <td><?= htmlspecialchars($info['titre']) ?></td>
                        <td class="date-cell"><?= date('d/m/Y H:i', strtotime($info['date_creation'])) ?></td>
                        <td>
                            <a href="?delete=<?= $info['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce flash info?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Aucun flash info</h3>
                <p>Commencez par ajouter votre premier flash info en utilisant le formulaire ci-dessus.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

     <script>
        // Confirmation pour la suppression
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('Êtes-vous sûr de vouloir supprimer ce flash info ?')) {
                    e.preventDefault();
                }
            });
        });


    </script>
</body>
</html>