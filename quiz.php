<?php
// quiz.php
require_once 'includes/header.php';
?>

<div class="quiz-main-container" style="animation: fadeIn 0.8s ease;">
    
    <!-- 1. INTRO CARD -->
    <div id="quiz-intro" class="glass-panel quiz-intro-card">
        <div class="quiz-header-icon">
            <i class="fa-solid fa-user-astronaut"></i>
        </div>
        <h2>Kuis Angkasa CosmoLearn</h2>
        <p>
            Uji pengetahuan Anda tentang tata surya, bintang, planet raksasa, dan hukum fisika alam semesta! Selesaikan 10 pertanyaan seru dan raih lencana kosmis tertinggi Anda!
        </p>
        <button id="btn-start-quiz" class="btn-primary">
            <i class="fa-solid fa-play"></i> Mulai Misi Kuis
        </button>
    </div>

    <!-- 2. ACTIVE QUIZ PLAY CARD -->
    <div id="quiz-play-card" class="glass-panel quiz-card">
        
        <!-- Progress Bar & Question Stats -->
        <div class="quiz-progress-bar-container">
            <div id="quiz-progress" class="quiz-progress-bar"></div>
        </div>
        
        <div class="quiz-meta">
            <span><i class="fa-solid fa-compass"></i> Pertanyaan <span id="q-current-index">1</span> dari <span id="q-total-count">10</span></span>
            <span><i class="fa-solid fa-star text-warning" style="color: var(--sun-color);"></i> Skor: <span id="quiz-score">0</span></span>
        </div>

        <!-- Question Title -->
        <div class="quiz-question-box">
            <h3 id="question-text">Bagaimanakah bunyi pertanyaan kuis disini?</h3>
        </div>

        <!-- Multiple Choice Options -->
        <div id="options-container" class="quiz-options-list">
            <button class="quiz-option-btn" data-index="0">
                <span><span class="option-letter">A</span> Merkurius</span>
                <span class="option-feedback-icon"></span>
            </button>
            <button class="quiz-option-btn" data-index="1">
                <span><span class="option-letter">B</span> Venus</span>
                <span class="option-feedback-icon"></span>
            </button>
            <button class="quiz-option-btn" data-index="2">
                <span><span class="option-letter">C</span> Bumi</span>
                <span class="option-feedback-icon"></span>
            </button>
            <button class="quiz-option-btn" data-index="3">
                <span><span class="option-letter">D</span> Mars</span>
                <span class="option-feedback-icon"></span>
            </button>
        </div>

        <!-- Educational Explanation Card (Shown after selection) -->
        <div id="quiz-explanation-box" class="explanation-box">
            <h4 id="explanation-title">
                <i class="fa-solid fa-circle-info"></i> Penjelasan Kosmis
            </h4>
            <p id="explanation-text-content">
                Penjelasan lengkap jawaban yang mendidik diletakkan di sini untuk memberikan wawasan tambahan bagi pengguna.
            </p>
        </div>

        <!-- Footer Control Buttons -->
        <div class="quiz-footer">
            <button id="btn-next-question" class="btn-primary" style="display: none;">
                Pertanyaan Berikutnya <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

    </div>

    <!-- 3. RESULTS CARD -->
    <div id="quiz-results" class="glass-panel quiz-results-card">
        
        <!-- Score Circle Visual -->
        <div class="score-radial">
            <svg class="score-circle-svg" width="140" height="140">
                <circle class="score-circle-bg" cx="70" cy="70" r="60"></circle>
                <circle id="score-circle-fill" class="score-circle-fill" cx="70" cy="70" r="60"></circle>
            </svg>
            <div class="score-text-inner">
                <span id="score-percentage">0%</span>
            </div>
        </div>

        <h3 id="results-headline" class="results-badge" style="color: var(--primary);">Kadet Luar Angkasa</h3>
        <p id="results-desc" class="results-comment">
            Bagus sekali! Anda berhasil menjawab 6 dari 10 pertanyaan dengan benar. Pelajari lagi ensiklopedia tata surya untuk meraih skor sempurna!
        </p>

        <!-- Actions -->
        <div class="results-actions">
            <button id="btn-restart-quiz" class="btn-primary">
                <i class="fa-solid fa-arrows-rotate"></i> Ulangi Kuis
            </button>
            <a href="index.php" class="btn-secondary">
                <i class="fa-solid fa-globe"></i> Peta Tata Surya
            </a>
        </div>

    </div>

</div>

<?php
require_once 'includes/footer.php';
?>
