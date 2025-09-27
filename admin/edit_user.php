<?php
session_start();
$pdo=include 'connexion.php';
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: connexionadmin.php");
    exit();
}

// Vérifier si l'ID de l'utlisateur est spécifié
if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$user_id = $_GET['id'];


$error_message = '';
$success_message = '';
$user = null;


    
    // Récupérer l'utilisateur à modifier
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        header("Location: users.php");
        exit();
    }
    
    // Traitement du formulaire de modification
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom']);
        $email= trim($_POST['email']);
        $password = trim($_POST['password']);
        $role= trim($_POST['role']);
        
        // Validation
        if (empty($nom) && empty($email) && empty($password) && empty($role)) {
            $error_message = "Tous les champs sont obligatoire.";
        } else {
            // Vérifier si un utlisateur a déjà ce email
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                $error_message = "Cet utilisateur existe déjà.";
            } else {
                // Mise à jour dans la base de données
                $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ?, mot_de_passe = ?, role = ? WHERE id = ?");
                $stmt->execute([$nom, $email, $password, $role, $user_id]);
                
                $success_message = "Utilisateur modifiée avec succès!";
                
                // Recharger de l'utilisateur
                $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un utlisateur - VOXAFRO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #f72585;
            --accent: #4cc9f0;
            --dark: #2b2d42;
            --light: #f8f9fa;
            --gray: #e9ecef;
            --text: #2b2d42;
            --text-light: #6c757d;
            --white: #ffffff;
            --success: #4caf50;
            --error: #f44336;
            --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --border-radius: 12px;
            --border-radius-sm: 8px;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f5f7f9;
            color: var(--text);
            min-height: 100vh;
        }

        .admin-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }

        .admin-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray);
        }

        .admin-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            margin-bottom: 0;
        }

        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: var(--border-radius-sm);
            padding: 0.75rem;
            border: 2px solid var(--gray);
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .alert {
            border-radius: var(--border-radius-sm);
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <div class="admin-container">
            <div class="admin-header">
                <h1 class="admin-title">Modifier l'utlisateur</h1>
                <a href="users.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>

            <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success_message ?>
            </div>
            <?php endif; ?>

            <div class="admin-card">
               <form action="" method="POST">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" 
                               value="<?= $user['nom'] ?>" 
                               required maxlength="100">
                        <div class="form-text">Le nom doit être unique et ne pas dépasser 100 caractères.</div>
                    </div>

                     <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= $user['email'] ?>" 
                               required >
                        <div class="form-text">Le email doit être unique et de cette forme votre@email.com </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" 
                               value="<?= $user['mot_de_passe'] ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Rôle</label>
                            <select id="role" name="role" required>
                                <option value="<?= $user['role'] ?>"><?php echo $user['role'] ?></option>
                            </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus"></i> Modifier l'utilisateur
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const adminCard = document.querySelector('.admin-card');
            adminCard.style.opacity = '0';
            adminCard.style.transform = 'translateY(20px)';
            adminCard.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            setTimeout(() => {
                adminCard.style.opacity = '1';
                adminCard.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>