<?php
// includes/footer.php
?>
    </main>

    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-brand">
                <span class="logo-text"><i class="fa-solid fa-circle-nodes"></i> CosmoLearn</span>
                <p>Website pembelajaran interaktif sistem tata surya untuk menjelajahi keajaiban alam semesta kita.</p>
            </div>
            <div class="footer-links">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="index.php">Tata Surya</a></li>
                    <li><a href="compare.php">Bandingkan Planet</a></li>
                    <li><a href="quiz.php">Kuis Angkasa</a></li>
                </ul>
            </div>
            <div class="footer-socials">
                <h4>Temukan Kami</h4>
                <div class="social-icons">
                    <a href="#" aria-label="Github"><i class="fa-brands fa-github"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" aria-label="Youtube"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> CosmoLearn. Dibuat dengan <i class="fa-solid fa-heart text-danger"></i> untuk eksplorasi kosmik.</p>
        </div>
    </footer>

    <!-- Background Stars Generation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const starsContainer = document.getElementById('stars-container');
            const shootingStarsContainer = document.getElementById('shooting-stars-container');
            
            // Generate Stars
            const totalStars = 150;
            for (let i = 0; i < totalStars; i++) {
                const star = document.createElement('div');
                star.classList.add('star');
                
                // Random position
                star.style.left = `${Math.random() * 100}%`;
                star.style.top = `${Math.random() * 100}%`;
                
                // Random size
                const size = Math.random() * 2 + 0.5;
                star.style.width = `${size}px`;
                star.style.height = `${size}px`;
                
                // Random animation duration & delay
                star.style.animationDuration = `${Math.random() * 3 + 2}s`;
                star.style.animationDelay = `${Math.random() * 5}s`;
                
                starsContainer.appendChild(star);
            }

            // Generate Shooting Stars periodically
            function createShootingStar() {
                const shootingStar = document.createElement('div');
                shootingStar.classList.add('shooting-star');
                
                // Random starting point (top or right)
                shootingStar.style.left = `${Math.random() * 80 + 10}%`;
                shootingStar.style.top = `${Math.random() * 40}%`;
                
                // Random duration
                const duration = Math.random() * 1.5 + 1;
                shootingStar.style.animationDuration = `${duration}s`;
                
                shootingStarsContainer.appendChild(shootingStar);
                
                // Remove star after animation completes
                setTimeout(() => {
                    shootingStar.remove();
                }, duration * 1000);
            }

            // Trigger shooting stars
            setInterval(createShootingStar, 4000);
            createShootingStar(); // first call

            // Mobile menu toggle
            const menuToggle = document.querySelector('.mobile-nav-toggle');
            const navMenu = document.querySelector('.nav-menu');
            
            if (menuToggle && navMenu) {
                menuToggle.addEventListener('click', () => {
                    navMenu.classList.toggle('active');
                    menuToggle.classList.toggle('active');
                    const icon = menuToggle.querySelector('i');
                    if (navMenu.classList.contains('active')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-xmark');
                    } else {
                        icon.classList.remove('fa-xmark');
                        icon.classList.add('fa-bars');
                    }
                });
            }
        });
    </script>
    
    <!-- Page Specific JavaScript Injection -->
    <?php
    $current_page_js = '';
    if ($current_page == 'index.php' || $current_page == '') {
        $current_page_js = 'assets/js/solar.js';
    } elseif ($current_page == 'quiz.php') {
        $current_page_js = 'assets/js/quiz.js';
    } elseif ($current_page == 'compare.php') {
        $current_page_js = 'assets/js/compare.js';
    }
    
    if (!empty($current_page_js)) {
        echo '<script src="' . $current_page_js . '"></script>';
    }
    ?>
</body>
</html>
