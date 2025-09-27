<?php 
    include 'header2.php';
    $pdo=include 'admin/connexion.php';
    ob_start();

    // Récupérer l'ID de l'article depuis l'URL
    $article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($article_id > 0) {
        // Récupérer l'article actuel avec les informations de l'auteur et de la catégorie
        $stmtArticle = $pdo->prepare("
            SELECT articles.*, categories.nom as categorie_nom, utilisateurs.nom as auteur_nom, utilisateurs.avatar_url
            FROM articles 
            JOIN categories ON articles.categorie_id = categories.id 
            JOIN utilisateurs ON articles.auteur_id = utilisateurs.id 
            WHERE articles.id = :article_id
        ");
        $stmtArticle->bindParam(':article_id', $article_id, PDO::PARAM_INT);
        $stmtArticle->execute();
        $article = $stmtArticle->fetch(PDO::FETCH_ASSOC);

        if ($article) {
            // Récupérer les articles populaires (vedettes)
            $stmtPopular = $pdo->query("
                SELECT articles.*, categories.nom as categorie_nom 
                FROM articles 
                JOIN categories ON articles.categorie_id = categories.id 
                WHERE est_vedette = 1 AND est_publie = 1 AND articles.id != $article_id
                ORDER BY date_publication DESC 
                LIMIT 3
            ");
            $popularArticles = $stmtPopular->fetchAll(PDO::FETCH_ASSOC);
            
         // Récupérer les articles similaires (même catégorie)
            $categorie_id = $article['categorie_id'];
            $stmtSimilar = $pdo->prepare("
                SELECT articles.*, categories.nom as categorie_nom 
                FROM articles 
                JOIN categories ON articles.categorie_id = categories.id 
                WHERE est_publie = 1 AND articles.categorie_id = :categorie_id AND articles.id != :article_id
                ORDER BY date_publication DESC 
                LIMIT 3
            ");

          $stmtSimilar->bindParam(':categorie_id', $categorie_id, PDO::PARAM_INT);
            $stmtSimilar->bindParam(':article_id', $article_id, PDO::PARAM_INT);
            $stmtSimilar->execute();
            $similarArticles = $stmtSimilar->fetchAll(PDO::FETCH_ASSOC);

            // Récupérer les commentaires validés pour cet article
$stmtComments = $pdo->prepare("
    SELECT * FROM commentaires 
    WHERE article_id = ? AND est_valide = TRUE 
    ORDER BY date_creation DESC
");
$stmtComments->execute([$article_id]);
$commentaires = $stmtComments->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire de commentaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commenter'])) {
    $auteur = $_POST['auteur'];
    $email = $_POST['email'];
    $contenu = $_POST['contenu'];
    
    // Insertion du commentaire (non validé par défaut)
    $stmtInsert = $pdo->prepare("
        INSERT INTO commentaires (article_id, auteur, email, contenu) 
        VALUES (?, ?, ?, ?)
    ");
    $stmtInsert->execute([$article_id, $auteur, $email, $contenu]);
    
    // Message de succès
    $message = "Votre commentaire a été soumis.";
}

             // Formater la date en français
            function formatDate($dateString) {
                $date = new DateTime($dateString);
                $formatter = new IntlDateFormatter('fr_FR', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
                return $formatter->format($date);
            }
        // Fonction pour estimer le temps de lecture
            function estimerTempsLecture($contenu) {
                $mots = str_word_count(strip_tags($contenu));
                $minutes = ceil($mots / 200);
                return $minutes;
            }
        } else {
            // Article non trouvé
            header("Location: index.php");
            exit();
        }
    } else {
        // ID d'article non valide
        header("Location: index.php");
        exit();
    }
    ob_end_flush();
?>
    <style>
        /* Section commentaires */
.commentaires {
    margin-top: 40px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.commentaire {
    background-color: white;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 15px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.commentaire-auteur {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 0.9rem;
}

.commentaire-auteur strong {
    color: #004a99;
}

.commentaire-contenu {
    line-height: 1.5;
}

.form-commentaire {
    background-color: white;
    padding: 20px;
    border-radius: 6px;
    margin-top: 30px;
}

.form-commentaire h4 {
    margin-bottom: 15px;
    color: #004a99;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
}

.form-commentaire button {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    transition: background-color 0.3s;
}

.form-commentaire button:hover {
    background-color: #0056b3;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 4px;
    margin-bottom: 15px;
}
    </style>

    <!-- Main Content -->
    <main class="container">
        <div class="main-layout">
            <!-- Article Content -->
            <div class="article-content-container">
                <article>
                    <div class="article-header">
                        <div class="article-meta">
                            <span class="category-tag"><?= htmlspecialchars($article['categorie_nom']) ?></span>
                            <span class="article-date">Publié le <?= formatDate($article['date_publication']) ?></span>
                        </div>
                        <h1 class="article-title"><?= htmlspecialchars($article['titre']) ?></h1>
                        <p class="article-excerpt"><?= htmlspecialchars($article['extrait']) ?></p>
                    </div>
                    
                    <img src="images/<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['titre']) ?>" class="article-image">
                    
                    
                   <div class="article-content">
                        <?= $article['contenu'] ?>
                    </div>
                    
                    <div class="article-footer">
                        <div class="article-stats">
                            <span><i class="far fa-eye"></i> <?= $article['nombre_vues'] ?> vues</span>
                            <span><i class="far fa-comment"></i> <?= $article['nombre_commentaires'] ?> commentaires</span>
                            <span><i class="far fa-clock"></i> <?= estimerTempsLecture($article['contenu']) ?> min de lecture</span>
                        </div>
                        <div class="share-buttons">
                            <a href="#" class="share-button"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="share-button"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="share-button"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="share-button"><i class="fas fa-link"></i></a>
                        </div>
                    </div>
                </article>

                <!-- Section des commentaires -->
<section class="commentaires">
    <h3>Commentaires (<?= count($commentaires) ?>)</h3>
    
    <?php if (isset($message)): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>
    
    <!-- Liste des commentaires -->
    <?php foreach ($commentaires as $commentaire): ?>
        <div class="commentaire">
            <div class="commentaire-auteur">
                <strong><?= htmlspecialchars($commentaire['auteur']) ?></strong>
                <span>le <?= formatDate($commentaire['date_creation']) ?></span>
            </div>
            <div class="commentaire-contenu">
                <?= nl2br(htmlspecialchars($commentaire['contenu'])) ?>
            </div>
        </div>
    <?php endforeach; ?>
    
    <!-- Formulaire d'ajout de commentaire -->
    <form method="POST" class="form-commentaire">
        <h4>Laisser un commentaire</h4>
        <div class="form-group">
            <label for="auteur">Nom *</label>
            <input type="text" id="auteur" name="auteur" required>
        </div>
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="contenu">Commentaire *</label>
            <textarea id="contenu" name="contenu" rows="4" required></textarea>
        </div>
        <button type="submit" name="commenter">Commenter</button>
    </form>
</section>
                
                <!-- Related Articles -->
                <section class="related-articles">
                    <div class="section-header">
                        <h2 class="section-title">Articles similaires</h2>
                    </div>
                    <div class="articles-grid">
                        <?php foreach ($similarArticles as $similar): ?>
                        <div class="article-card">
                            <a href="article.php?id=<?= $similar['id'] ?>">
                            <img src="images/<?= htmlspecialchars($similar['image']) ?>" alt="<?= htmlspecialchars($similar['titre']) ?>">
                            </a>
                            <div class="article-card-content">
                                <span class="category-tag"><?= htmlspecialchars($similar['categorie_nom']) ?></span>
                                <h3 class="article-card-title"><?= htmlspecialchars($similar['titre']) ?></h3>
                                <div class="article-meta">
                                    <span class="article-date"><?= formatDate($similar['date_publication']) ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
            
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Author Bio -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">À propos de l'auteur</h3>
                    <div class="author-bio">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                            <?php if (!empty($article['avatar_url'])): ?>
                            <img src="images/<?= htmlspecialchars($article['avatar_url']) ?>" alt="<?= htmlspecialchars($article['auteur_nom']) ?>" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                            <?php else: ?>
                            <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                <?= substr($article['auteur_nom'], 0, 1) ?>
                            </div>
                            <?php endif; ?>
                            <div>
                                <h4><?= htmlspecialchars($article['auteur_nom']) ?></h4>
                                <p style="color: var(--text-light); font-size: 0.9rem;">Auteur</p>
                            </div>
                        </div>
                        <p style="font-size: 0.9rem;">Découvrez plus d'articles de cet auteur passionné..</p>
                    </div>
                </div>
                
                <!-- Trending Articles -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">Articles populaires</h3>
                     <div class="trending-articles">
                        <?php foreach ($popularArticles as $popular): ?>
                        <div class="trending-article">
                            <a href="article.php?id=<?= $popular['id'] ?>">
                             <img src="images/<?= htmlspecialchars($popular['image']) ?>" alt="<?= htmlspecialchars($popular['titre']) ?>">
                            </a>
                             <div class="trending-article-content">
                                <h4><?= htmlspecialchars($popular['titre']) ?></h4>
                                <span class="article-date"><?= formatDate($popular['date_publication']) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Ad Space -->
                <div class="ad-space">
                    <span class="ad-label">Publicité</span>
                    <div class="ad-content">
                        <h3>Formation React avancée</h3>
                        <p>Maîtrisez React avec notre formation complète pour développeurs</p>
                    </div>
                    <a href="#" class="ad-cta">Découvrir</a>
                </div>
                
                <!-- Newsletter Signup -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">Restez informé</h3>
                    <p style="font-size: 0.9rem; margin-bottom: 1rem;">Inscrivez-vous à notre newsletter pour recevoir les dernières actualités.</p>
                    <form style="display: flex; gap: 0.5rem;">
                        <input type="email" placeholder="Votre email" style="flex: 1; padding: 0.5rem; border: 1px solid var(--gray); border-radius: 4px; font-size: 0.9rem;">
                        <button type="submit" style="background: var(--primary); color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;">Ok</button>
                    </form>
                </div>
            </aside>
        </div>
        
        <!-- Newsletter -->
        <section class="newsletter">
            <div class="container">
                <h2>Ne manquez aucun article</h2>
                <p>Abonnez-vous à notre newsletter pour recevoir nos dernières actualités directement dans votre boîte mail.</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" placeholder="Votre adresse email" required>
                    <button type="submit">S'abonner</button>
                </form>
            </div>
        </section>
    </main>

<?php

include 'footer2.php';
?>