<?php
session_start();
$pdo=include 'connexion.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: connexionadmin.php");
    exit();
}


    
    // Récupérer les statistiques
    $totalArticles = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
    $totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $totalUsers = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
    $publishedArticles = $pdo->query("SELECT COUNT(*) FROM articles WHERE est_publie = 1")->fetchColumn();
    
    
    
    // Récupérer les articles pour le datatable
    $articles = $pdo->query("
        SELECT articles.*, categories.nom as categorie_nom, utilisateurs.nom as auteur_nom 
        FROM articles 
        JOIN categories ON articles.categorie_id = categories.id 
        JOIN utilisateurs ON articles.auteur_id = utilisateurs.id 
        ORDER BY articles.date_publication DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $redacteurpubs= $pdo->query("
        SELECT articles.*, categories.nom as categorie_nom, utilisateurs.nom as auteur_nom
        FROM articles 
        JOIN categories ON articles.categorie_id = categories.id 
        JOIN utilisateurs ON articles.auteur_id = utilisateurs.id 
        WHERE utilisateurs.role ='redacteur'
        ORDER BY articles.date_publication DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
    

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrateur - VOXAFRO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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
            --warning: #ff9800;
            --error: #f44336;
            --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --gradient-secondary: linear-gradient(135deg, #f72585 0%, #b5179e 100%);
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --border-radius: 12px;
            --border-radius-sm: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f5f7f9;
            color: var(--text);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 250px;
            background: var(--white);
            box-shadow: var(--shadow-md);
            z-index: 1000;
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray);
        }

        .sidebar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .sidebar-brand i {
            margin-right: 0.5rem;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-item {
            margin-bottom: 0.2rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.5rem;
            color: var(--text);
            text-decoration: none;
            transition: var(--transition);
            border-left: 4px solid transparent;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .nav-link i {
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
        }

        .nav-dropdown {
            list-style: none;
            padding-left: 2.5rem;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .nav-dropdown.show {
            max-height: 500px;
        }

        .nav-dropdown .nav-link {
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 1.5rem;
            transition: var(--transition);
        }

        /* Header */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray);
        }

        .welcome-text h1 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .welcome-text p {
            color: var(--text-light);
            margin-bottom: 0;
        }

        .user-menu {
            display: flex;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-right: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 0.75rem;
        }

        .logout-btn {
            background: var(--gradient-secondary);
            color: var(--white);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.5rem;
        }

        .stat-icon.primary {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .stat-icon.success {
            background: rgba(76, 175, 80, 0.1);
            color: var(--success);
        }

        .stat-icon.warning {
            background: rgba(255, 152, 0, 0.1);
            color: var(--warning);
        }

        .stat-icon.error {
            background: rgba(244, 67, 54, 0.1);
            color: var(--error);
        }

        .stat-info h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .stat-info p {
            color: var(--text-light);
            margin-bottom: 0;
        }

        /* Data Table */
        .data-table-container {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            margin-bottom: 2rem;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .table-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            margin-bottom: 0;
        }

        .add-btn {
            background: var(--gradient-primary);
            color: var(--white);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .add-btn i {
            margin-right: 0.5rem;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
            color: var(--white);
        }

        .data-table {
          display: flex;
          gap: 20px;
          justify-content: space-between;
         margin: 20px 0;
        }

.data-table > div {
    flex: 1;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 15px;
}
        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
            }
            
            .sidebar-brand span,
            .nav-link span {
                display: none;
            }
            
            .nav-link i {
                margin-right: 0;
            }
            
            .main-content {
                margin-left: 80px;
            }
        }
        
        @media (max-width: 768px) {

             .data-table {
        flex-direction: column;
         }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .admin-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .user-menu {
                margin-top: 1rem;
                width: 100%;
                justify-content: space-between;
            }
        }
        
        @media (max-width: 576px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .stat-card {
                flex-direction: column;
                text-align: center;
            }
            
            .stat-icon {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }

        /* Custom DataTables style */
        .dataTables_wrapper {
            margin-top: 1rem;
        }
        
        .badge-published {
            background-color: var(--success);
        }
        
        .badge-draft {
            background-color: var(--warning);
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <!-- <div class="sidebar">
        <div class="sidebar-header">
            <a href="dashboard.php" class="sidebar-brand">
                <i class="fas fa-globe"></i>
                <span>NooCulture</span>
            </a>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            
                <div class="nav-item">
                <a href="categories.php" class="nav-link">
                    <span>Catégories</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </a>
                </div>
                
            
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-newspaper"></i>
                    <span>Articles</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="users.php" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Utilisateurs</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="settings.php" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Paramètres</span>
                </a>
            </div>
        </nav>
    </div> -->
    <?php include 'sidebar.php'; ?>
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="admin-header">
            <div class="welcome-text">
                <h1>Tableau de bord</h1>
                <p>Bienvenue, <?= htmlspecialchars($_SESSION['admin_name']) ?>!</p>
            </div>
            
            <div class="user-menu">
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['admin_name'], 0, 1)) ?>
                    </div>
                    <div>
                        <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong>
                        <div style="font-size: 0.8rem; color: var(--text-light);">
                            <?= ucfirst($_SESSION['admin_role']) ?>
                        </div>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $totalArticles ?></h3>
                    <p>Articles publiés</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $publishedArticles ?></h3>
                    <p>Articles en ligne</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="fas fa-folder"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $totalCategories ?></h3>
                    <p>Catégories</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon error">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $totalUsers ?></h3>
                    <p>Utilisateurs</p>
                </div>
            </div>
        </div>
    <div class="data-table">
        <!-- Articles Table -->
        <div class="data-table-container">
            <div class="table-header">
                <h2 class="table-title">Articles plus vues</h2>
                <!-- <a href="add_article.php" class="add-btn">
                    <i class="fas fa-plus"></i> Nouvel article
                </a> -->
            </div>
            
            <table id="articlesTable1" class="table table-striped" style="width:50%;">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Auteur</th>
                        <th>Date de publication</th>
                        <th>Vues</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?= htmlspecialchars($article['titre']) ?></td>
                        <td><?= htmlspecialchars($article['categorie_nom']) ?></td>
                        <td><?= htmlspecialchars($article['auteur_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($article['date_publication'])) ?></td>
                        <td><?= $article['nombre_vues'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php if ($_SESSION['admin_role']  === 'admin'): ?>
        <div class="data-table-container">
            <div class="table-header">
                <h2 class="table-title">Liste des articles </h2>
                <a href="add_article.php" class="add-btn">
                    <i class="fas fa-plus"></i> Nouvel article
                </a>
            </div>
            
            <table id="articlesTable2" class="table table-striped" style="width:50%;">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Auteur</th>
                        <th>Date de publication</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?= htmlspecialchars($article['titre']) ?></td>
                        <td><?= htmlspecialchars($article['categorie_nom']) ?></td>
                        <td><?= htmlspecialchars($article['auteur_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($article['date_publication'])) ?></td>
                        <td>
                            <?php if ($article['est_publie']): ?>
                                <span class="badge badge-published">Publié</span>
                            <?php else: ?>
                                <span class="badge badge-draft">Brouillon</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit_article.php?id=<?= $article['id'] ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete_article.php?id=<?= $article['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="data-table-container">
            <div class="table-header">
                <h2 class="table-title">Liste des articles </h2>
                <a href="add_article.php" class="add-btn">
                    <i class="fas fa-plus"></i> Nouvel article
                </a>
            </div>
            
            <table id="articlesTable2" class="table table-striped" style="width:50%;">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Auteur</th>
                        <th>Date de publication</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($redacteurpubs as $redacteurpub): ?>
                    <tr>
                        <td><?= htmlspecialchars($redacteurpub['titre']) ?></td>
                        <td><?= htmlspecialchars($redacteurpub['categorie_nom']) ?></td>
                        <td><?= htmlspecialchars($redacteurpub['auteur_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($redacteurpub['date_publication'])) ?></td>
                        <td>
                            <?php if ($redacteurpub['est_publie']): ?>
                                <span class="badge badge-published">Publié</span>
                            <?php else: ?>
                                <span class="badge badge-draft">Brouillon</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit_article.php?id=<?= $redacteurpub['id'] ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete_article.php?id=<?= $redacteurpub['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    </div>
</div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Initialiser DataTables
        $(document).ready(function() {
            $('#articlesTable1').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json'
                },
                responsive: true,
                order: [[4, 'desc']]
            });
        });

         $(document).ready(function() {
            $('#articlesTable2').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json'
                },
                responsive: true,
                order: [[3, 'desc']]
            });
        });
        
    </script>
</body>
</html>