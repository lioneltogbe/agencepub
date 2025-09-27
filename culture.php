<?php
include 'header.php';
$pdo=include 'admin/connexion.php';
ob_start();

   $stmt= $pdo->query("
        SELECT articles.*, categories.nom as categorie_nom 
        FROM articles 
        JOIN categories ON articles.categorie_id = categories.id 
        WHERE est_publie = 1 AND articles.categorie_id=3
        ORDER BY date_publication DESC 
        LIMIT 10
    ");

 $articles= $stmt->fetchAll(PDO::FETCH_ASSOC);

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

<main class="container">
    <section class="featured-section">
            <div class="section-header">
                <h2 class="section-title">Dernières actualités</h2>
                <a href="#" class="view-all">Voir tout <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="articles-grid">
                <?php foreach ($articles as $article): ?>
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