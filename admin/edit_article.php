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

// Connexion à la base de données
$host = '127.0.0.1:3306';
$dbname = 'articlesdb';
$username = 'root';
$password = '';

$categories = [];
$article = null;


    
    // Récupérer les catégories
    $categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer l'article à modifier
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$article_id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$article) {
        header("Location: dashboard.php");
        exit();
    }
    
    // Traitement du formulaire de modification
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = $_POST['titre'];
        $extrait = $_POST['extrait'];
        $contenu = $_POST['contenu'];
        $categorie_id = $_POST['categorie_id'];
        $est_vedette = isset($_POST['est_vedette']) ? 1 : 0;
        $est_publie = isset($_POST['est_publie']) ? 1 : 0;
        $mots_cles = $_POST['mots_cles'];
        
        // Gestion de l'upload d'image
        $image = $article['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../images/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Supprimer l'ancienne image si elle existe
            if (!empty($article['image']) && file_exists($uploadDir . $article['image'])) {
                unlink($uploadDir . $article['image']);
            }
            
            $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
            $uploadFile = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                $image = $fileName;
            }
        }
        
        // Mise à jour dans la base de données
        $stmt = $pdo->prepare("
            UPDATE articles 
            SET titre = ?, extrait = ?, contenu = ?, image = ?, categorie_id = ?, 
                est_vedette = ?, est_publie = ?, mots_cles = ?
            WHERE id = ?
        ");
        
        $stmt->execute([
            $titre, $extrait, $contenu, $image, $categorie_id, 
            $est_vedette, $est_publie, $mots_cles, $article_id
        ]);
        
        $success_message = "Article modifié avec succès!";
        
        // Recharger les données de l'article
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
        $stmt->execute([$article_id]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC);
    }

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un article - VOXAFRO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Même style que add_article.php */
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
            max-width: 1200px;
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

        .form-control, .form-select {
            border-radius: var(--border-radius-sm);
            padding: 0.75rem;
            border: 2px solid var(--gray);
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .editor-toolbar {
            background-color: var(--light);
            padding: 0.5rem;
            border-radius: var(--border-radius-sm) var(--border-radius-sm) 0 0;
            border: 2px solid var(--gray);
            border-bottom: none;
        }

        .editor-content {
            min-height: 300px;
            border-radius: 0 0 var(--border-radius-sm) var(--border-radius-sm);
            border: 2px solid var(--gray);
            padding: 1rem;
        }

        .image-preview {
            max-width: 300px;
            margin-top: 1rem;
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
                <h1 class="admin-title">Modifier l'article</h1>
                <a href="dashboard.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success_message ?>
            </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
            </div>
            <?php endif; ?>

            <div class="admin-card">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre de l'article</label>
                                <input type="text" class="form-control" id="titre" name="titre" 
                                       value="<?= htmlspecialchars($article['titre']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="extrait" class="form-label">Extrait</label>
                                <textarea class="form-control" id="extrait" name="extrait" rows="3" required><?= htmlspecialchars($article['extrait']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="contenu" class="form-label">Contenu</label>
                                <div class="editor-toolbar">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="formatText('bold')"><i class="fas fa-bold"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="formatText('italic')"><i class="fas fa-italic"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="formatText('underline')"><i class="fas fa-underline"></i></button>
                                </div>
                                <textarea class="form-control editor-content" id="contenu" name="contenu" required><?= htmlspecialchars($article['contenu']) ?></textarea>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="categorie_id" class="form-label">Catégorie</label>
                                <select class="form-select" id="categorie_id" name="categorie_id" required>
                                    <option value="">Sélectionner une catégorie</option>
                                    <?php foreach ($categories as $categorie): ?>
                                    <option value="<?= $categorie['id'] ?>" <?= $categorie['id'] == $article['categorie_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($categorie['nom']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Image principale</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                <?php if (!empty($article['image'])): ?>
                                <div class="mt-2">
                                    <img id="imagePreview" class="image-preview img-thumbnail" 
                                         src="../images/<?= htmlspecialchars($article['image']) ?>" 
                                         alt="Image actuelle">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="supprimer_image" name="supprimer_image">
                                        <label class="form-check-label" for="supprimer_image">Supprimer l'image</label>
                                    </div>
                                </div>
                                <?php else: ?>
                                <img id="imagePreview" class="image-preview img-thumbnail mt-2" 
                                     src="" alt="Aperçu de l'image" style="display: none;">
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="mots_cles" class="form-label">Mots-clés (séparés par des virgules)</label>
                                <input type="text" class="form-control" id="mots_cles" name="mots_cles" 
                                       value="<?= htmlspecialchars($article['mots_cles']) ?>">
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="est_vedette" name="est_vedette" 
                                           <?= $article['est_vedette'] ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="est_vedette">Mettre en vedette</label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="est_publie" name="est_publie" 
                                           <?= $article['est_publie'] ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="est_publie">Publier</label>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Enregistrer les modifications
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function formatText(format) {
            const textarea = document.getElementById('contenu');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            
            let formattedText = '';
            switch(format) {
                case 'bold':
                    formattedText = '<strong>' + selectedText + '</strong>';
                    break;
                case 'italic':
                    formattedText = '<em>' + selectedText + '</em>';
                    break;
                case 'underline':
                    formattedText = '<u>' + selectedText + '</u>';
                    break;
            }
            
            textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
        }
    </script>
</body>
</html>