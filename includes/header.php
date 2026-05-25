<?php
// includes/header.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CosmoLearn - Tata Surya Interaktif</title>
    <!-- Google Fonts: Space Grotesk & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Space Stars Background Canvas/Element -->
    <div id="stars-container"></div>
    <div id="shooting-stars-container"></div>

    <header class="main-header">
        <div class="header-container">
            <a href="index.php" class="logo">
                <span class="logo-icon"><i class="fa-solid fa-circle-nodes"></i></span>
                <span class="logo-text">CosmoLearn</span>
            </a>
            
            <nav class="nav-menu">
                <ul>
                    <li>
                        <a href="index.php" class="<?php echo ($current_page == 'index.php' || $current_page == '') ? 'active' : ''; ?>">
                            <i class="fa-solid fa-globe"></i> Tata Surya
                        </a>
                    </li>
                    <li>
                        <a href="compare.php" class="<?php echo ($current_page == 'compare.php') ? 'active' : ''; ?>">
                            <i class="fa-solid fa-scale-balanced"></i> Bandingkan Planet
                        </a>
                    </li>
                    <li>
                        <a href="quiz.php" class="<?php echo ($current_page == 'quiz.php') ? 'active' : ''; ?>">
                            <i class="fa-solid fa-rocket"></i> Kuis Angkasa
                        </a>
                    </li>
                </ul>
            </nav>

            <button class="mobile-nav-toggle" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <main class="main-content">
