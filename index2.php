<?php
include 'header.php';
$pdo=include 'admin/connexion.php';
ob_start();

 // Récupérer l'article vedette (le plus récent avec est_vedette = 1)
    $stmtFeatured = $pdo->query("
        SELECT articles.*, categories.nom as categorie_nom 
        FROM articles 
        JOIN categories ON articles.categorie_id = categories.id 
        WHERE est_vedette = 1 AND est_publie = 1 
        ORDER BY date_publication DESC 
        LIMIT 1
    ");
  $featuredArticle = $stmtFeatured->fetch(PDO::FETCH_ASSOC);

 // Récupérer 3 articles secondaires (les plus récents après l'article vedette)
    $stmtSecondary = $pdo->query("
        SELECT articles.*, categories.nom as categorie_nom 
        FROM articles 
        JOIN categories ON articles.categorie_id = categories.id 
        WHERE est_publie = 1 AND articles.id != " . ($featuredArticle ? $featuredArticle['id'] : 0) . " 
        ORDER BY date_publication DESC 
        LIMIT 3
    ");
    $secondaryArticles = $stmtSecondary->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les articles pour la section "Dernières actualités"
    $stmtLatest = $pdo->query("
        SELECT articles.*, categories.nom as categorie_nom 
        FROM articles 
        JOIN categories ON articles.categorie_id = categories.id 
        WHERE est_publie = 1 
        ORDER BY date_publication DESC 
        LIMIT 6
    ");
    $latestArticles = $stmtLatest->fetchAll(PDO::FETCH_ASSOC);


// Fonction pour formater la date en français
function formatDate($dateString) {
    $date = new DateTime($dateString);
    $formatter = new IntlDateFormatter('fr_FR', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
    return $formatter->format($date);
}

// Fonction pour estimer le temps de lecture
function estimerTempsLecture($contenu) {
    $mots = str_word_count(strip_tags($contenu));
    $minutes = ceil($mots / 200); // On estime 200 mots par minute
    return $minutes;
}
ob_end_flush();

?>    

    <!-- Main Content -->
    <main class="container">
        <!-- Featured Articles Section -->
        <section class="featured-section">
            <div class="section-header">
                <h2 class="section-title">Top Articles</h2>
            </div>
            
            <div class="featured-grid">
                <!-- Main Article -->
                <?php if ($featuredArticle): ?>
                <div class="main-article">
                <a href="article.php?id=<?= $featuredArticle['id'] ?>">
                 <img src="images/<?= htmlspecialchars($featuredArticle['image']) ?>" alt="<?= htmlspecialchars($featuredArticle['titre']) ?>">
                </a> 
                 <div class="main-article-content">
                        <div class="article-meta">
                        <span class="category-tag"><?= htmlspecialchars($featuredArticle['categorie_nom']) ?></span>
                        <span class="article-date"><?= formatDate($featuredArticle['date_publication']) ?></span>
                    </div>
                        <h3 class="article-title"><?= htmlspecialchars($featuredArticle['titre']) ?></h3>
                        <p class="article-excerpt"><?= htmlspecialchars($featuredArticle['extrait']) ?></p>
                        <div class="article-excerpt"><?= htmlspecialchars($featuredArticle['contenu']) ?></div>
                        <div class="article-stats">
                        <span><i class="far fa-eye"></i> <?= $featuredArticle['nombre_vues'] ?></span>
                        <span><i class="far fa-comment"></i> <?= $featuredArticle['nombre_commentaires'] ?></span>
                        <span><i class="far fa-clock"></i> <?= estimerTempsLecture($featuredArticle['contenu']) ?> min</span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Side Articles -->
                <div class="side-articles">
                <?php foreach ($secondaryArticles as $article): ?>
                    <div class="side-article">
                    <a href="article.php?id=<?= $article['id'] ?>">
                        <img src="images/<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['titre']) ?>" class="article-card-secondary-img">
                    </a>
                        <div class="side-article-content">
                        <h4 class="side-article-title"><?= htmlspecialchars($article['titre']) ?></h4>
                        
                        <div class="article-meta">
                            <span class="category-tag"><?= htmlspecialchars($article['categorie_nom']) ?></span>
                            <span class="article-date" style="font-size: 12px;"><?= formatDate($article['date_publication']) ?></span>
                        </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Regular Articles Section -->
        <section class="featured-section">
            <div class="section-header">
                <h2 class="section-title">Dernières actualités</h2>
                <a href="#" class="view-all">Voir tout <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="articles-grid">
                <?php foreach ($latestArticles as $article): ?>
                <div class="article-card">
                <a href="article.php?id=<?= $article['id'] ?>">
                    <img src="images/<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['titre']) ?>" class="article-card-img">
                </a> 
                    <div class="article-card-content">
                        <span class="category-tag"><?= htmlspecialchars($article['categorie_nom']) ?></span>
                    <h3 class="article-card-title"><?= htmlspecialchars($article['titre']) ?></h3>
                    <p class="article-excerpt"><?= htmlspecialchars($article['extrait']) ?></p>
                    <div class="article-meta">
                        <span class="article-date"><?= formatDate($article['date_publication']) ?></span>
                        <span><i class="far fa-clock"></i> <?= estimerTempsLecture($article['contenu']) ?> min</span>
                    </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <!-- Newsletter -->
    <section class="newsletter">
        <div class="container">
            <h2>Restez informé</h2>
            <p>Inscrivez-vous à notre newsletter pour recevoir les dernières actualités directement dans votre boîte mail.</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="Votre adresse email" required>
                <button type="submit"> <?php echo "S'abonner" ?></button>
            </form>
        </div>
    </section>

    <!-- Footer -->
<?php
include 'footer.php'; 
?>