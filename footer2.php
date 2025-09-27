<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>VOXAFRO</h3>
                    <p>Votre source d'information privilégiée pour les actualités culturelles, politiques et technologiques.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Catégories</h3>
                    <ul>
                        <li><a href="politique.php">Politique</a></li>
                        <li><a href="culture.php">Culture</a></li>
                        <li><a href="technologie.php">Technologie</a></li>
                        <li><a href="sport.php">Sports</a></li>
                        <li><a href="#">Économie</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Navigation</h3>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="#">À propos</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Mentions légales</a></li>
                        <li><a href="#">Politique de confidentialité</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Rue de l'Information</li>
                        <li><i class="fas fa-city"></i> Cotonou, Bénin</li>
                        <li><i class="fas fa-envelope"></i> contact@agence.info</li>
                        <li><i class="fas fa-phone"></i> +229 000 000 000</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
               <a href="https://agenceafrodigital.com"> 
                <p>&copy; 2025 agenceAfrodigital. Tous droits réservés.</p>
               </a>
            </div>
        </div>
    </footer>

    <script>
        // Menu mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
        
        // Newsletter form
        document.getElementById('newsletterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Merci de vous être abonné à notre newsletter !');
            this.reset();
        });

        // Animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const articles = document.querySelectorAll('.article-card, .trending-article');
            
            articles.forEach(article => {
                article.style.opacity = '0';
                article.style.transform = 'translateY(20px)';
                article.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            });
            
            setTimeout(function() {
                articles.forEach((article, index) {
                    setTimeout(() => {
                        article.style.opacity = '1';
                        article.style.transform = 'translateY(0)';
                    }, 100 * index);
                });
            }, 300);
        });
    </script>
</body>
</html>
</body>
</html>