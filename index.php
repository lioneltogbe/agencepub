<?php
include 'header.php';
$pdo = include 'admin/connexion.php';
ob_start();

// Récupérer les flash infos actives depuis la base de données
$stmtFlash = $pdo->query("
    SELECT titre 
    FROM flashinfo  
    ORDER BY date_creation DESC 
    LIMIT 5
");
$flashInfos = $stmtFlash->fetchAll(PDO::FETCH_ASSOC);


// Récupérer 3 articles vedettes (est_vedette = 1)
$stmtFeatured = $pdo->query("
    SELECT articles.*, categories.nom as categorie_nom 
    FROM articles 
    JOIN categories ON articles.categorie_id = categories.id 
    WHERE est_vedette = 1 AND est_publie = 1 
    ORDER BY date_publication DESC 
    LIMIT 3
");
$featuredArticles = $stmtFeatured->fetchAll(PDO::FETCH_ASSOC);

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

<style>
    /* Styles pour la mise en page en pizza */
    .featured-pizza {
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-template-rows: 80vh;
        gap: 25px;
        margin-bottom: 40px;
    }
    
    .main-article-pizza {
        grid-column: 1;
        grid-row: 1;
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .main-article-pizza:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.25);
    }
    
    .main-article-pizza img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .main-article-pizza:hover img {
        transform: scale(1.05);
    }
    
    .main-article-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 30px 20px;
        background: linear-gradient(transparent, rgba(0,0,0,0.8));
        color: white;
    }
    
    .right-column-pizza {
        grid-column: 2;
        grid-row: 1;
        display: grid;
        grid-template-rows: 60% 40%;
        gap: 25px;
    }
    
    .side-article-pizza {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .side-article-pizza:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.25);
    }
    
    .side-article-pizza img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .side-article-pizza:hover img {
        transform: scale(1.05);
    }
    
    .side-article-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 20px 15px;
        background: linear-gradient(transparent, rgba(0,0,0,0.8));
        color: white;
    }
    
    .category-tag-pizza {

         display: inline-block;
            background: var(--gradient-secondary);
            color: var(--white);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            margin-right: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
    }
    
    .article-title-pizza {
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: 10px;
        line-height: 1.3;
        color: white;
    }
    
    .main-article-pizza .article-title-pizza {
        font-size: 2rem;
    }
    
    .article-excerpt-pizza {
        font-size: 0.95rem;
        opacity: 0.9;
        color: white;
    }
    
    .article-meta-pizza {
        display: flex;
        gap: 15px;
        margin-top: 10px;
        font-size: 0.85rem;
        color: #ddd;
    }

        .flash-infos-container {
    background: linear-gradient(to right, #b30000, #ff4d4d);
    border-radius: 4px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    height: 40px;
}

.flash-title {
    display: flex;
    align-items: center;
    background-color: rgba(179, 0, 0, 0.9); /* rouge semi-transparent */
    color: #fff;
    font-weight: bold;
    font-size: 0.9rem;
    padding: 0 15px;
    height: 100%;
    white-space: nowrap;
}

.flash-title i {
    margin-right: 8px;
    color: #ffcc00; /* jaune accent pour l’éclair */
}

.flash-news {
    flex: 1;
    position: relative;
    height: 100%;
    overflow: hidden;
    background-color: rgba(255, 255, 255, 0.92); /* moitié transparent */
 /* moitié transparent */
 /* léger contraste */
}

        
        .marquee-container {
            height: 100%;
            display: flex;
            align-items: center;
            overflow: hidden;
        }
        
        .marquee-content {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 30s linear infinite;
            white-space: nowrap;
        }
        
        .marquee-content:hover {
            animation-play-state: paused;
        }
        
        .news-item {
            display: inline-block;
            margin-right: 40px;
            color: red;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .news-item::before {
            content: "•";
            color: red;
            font-weight: bold;
            margin-right: 10px;
        }
        
        @keyframes marquee {
            0% {
                transform: translate(0, 0);
            }
            100% {
                transform: translate(-100%, 0);
            }
        }
    
    /* Responsive */
    @media (max-width: 992px) {
        .featured-pizza {
            grid-template-columns: 1fr;
            grid-template-rows: auto;
        }
        
        .right-column-pizza {
            grid-column: 1;
            grid-row: 2;
        }
        
        .main-article-pizza {
            height: 70vh;
            margin-bottom: 25px;
        }
    }
    
    @media (max-width: 768px) {
        .right-column-pizza {
            grid-template-rows: auto auto;
            gap: 20px;
        }
        
        .side-article-pizza {
            height: 300px;
        }

         .flash-infos-container {
                flex-direction: column;
                height: auto;
            }
            
            .flash-title {
                width: 100%;
                padding: 8px 15px;
            }
            
            .flash-news {
                width: 100%;
            }
    }
</style>
  
<div class="flash-infos-container">
    <div class="flash-title">
        <i class="fas fa-bolt"></i> FLASH INFOS
    </div>
    <div class="flash-news">
        <div class="marquee-container">
            <div class="marquee-content">
                <?php foreach ($flashInfos as $info): ?>
                    <span class="news-item"><?= htmlspecialchars($info['titre']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<!-- Main Content -->
<main class="container">
    <!-- Featured Articles Section avec mise en page pizza -->
    <section class="featured-section">
        <div class="section-header">
            <h2 class="section-title">À LA UNE</h2>
        </div>
        
        <div class="featured-pizza">
            <?php if (count($featuredArticles) > 0): ?>
                <!-- Article principal (50% largeur, 100% hauteur) -->
                <article class="main-article-pizza">
                    <a href="article.php?id=<?= $featuredArticles[0]['id'] ?>">
                        <img src="images/<?= htmlspecialchars($featuredArticles[0]['image']) ?>" alt="<?= htmlspecialchars($featuredArticles[0]['titre']) ?>">
                    </a>
                    <div class="main-article-overlay">
                        <span class="category-tag-pizza"><?= htmlspecialchars($featuredArticles[0]['categorie_nom']) ?></span>
                        <h3 class="article-title-pizza"><?= htmlspecialchars($featuredArticles[0]['titre']) ?></h3>
                        <p class="article-excerpt-pizza"><?= htmlspecialchars($featuredArticles[0]['extrait']) ?></p>
                        <div class="article-meta-pizza">
                            <span><i class="far fa-eye"></i> <?= $featuredArticles[0]['nombre_vues'] ?></span>
                            <span><i class="far fa-comment"></i> <?= $featuredArticles[0]['nombre_commentaires'] ?></span>
                            <span><i class="far fa-clock"></i> <?= estimerTempsLecture($featuredArticles[0]['contenu']) ?> min</span>
                        </div>
                    </div>
                </article>
                
                <div class="right-column-pizza">
                    <?php if (count($featuredArticles) > 1): ?>
                        <!-- Article secondaire haut (60% hauteur) -->
                        <article class="side-article-pizza">
                            <a href="article.php?id=<?= $featuredArticles[1]['id'] ?>">
                                <img src="images/<?= htmlspecialchars($featuredArticles[1]['image']) ?>" alt="<?= htmlspecialchars($featuredArticles[1]['titre']) ?>">
                            </a>
                            <div class="side-article-overlay">
                                <span class="category-tag-pizza"><?= htmlspecialchars($featuredArticles[1]['categorie_nom']) ?></span>
                                <h4 class="article-title-pizza"><?= htmlspecialchars($featuredArticles[1]['titre']) ?></h4>
                                <div class="article-meta-pizza">
                                    <span><i class="far fa-clock"></i> <?= estimerTempsLecture($featuredArticles[1]['contenu']) ?> min</span>
                                </div>
                            </div>
                        </article>
                    <?php endif; ?>
                    
                    <?php if (count($featuredArticles) > 2): ?>
                        <!-- Article secondaire bas (40% hauteur) -->
                        <article class="side-article-pizza">
                            <a href="article.php?id=<?= $featuredArticles[2]['id'] ?>">
                                <img src="images/<?= htmlspecialchars($featuredArticles[2]['image']) ?>" alt="<?= htmlspecialchars($featuredArticles[2]['titre']) ?>">
                            </a>
                            <div class="side-article-overlay">
                                <span class="category-tag-pizza"><?= htmlspecialchars($featuredArticles[2]['categorie_nom']) ?></span>
                                <h4 class="article-title-pizza"><?= htmlspecialchars($featuredArticles[2]['titre']) ?></h4>
                                <div class="article-meta-pizza">
                                    <span><i class="far fa-clock"></i> <?= estimerTempsLecture($featuredArticles[2]['contenu']) ?> min</span>
                                </div>
                            </div>
                        </article>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p>Aucun article vedette pour le moment.</p>
            <?php endif; ?>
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

  <!-- Font Awesome pour les icônes -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<!-- Footer -->
<?php
include 'footer.php'; 
?>