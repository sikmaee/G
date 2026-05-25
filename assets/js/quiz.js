// assets/js/quiz.js

document.addEventListener('DOMContentLoaded', () => {
    // 1. Kuis Questions Database
    const QUIZ_QUESTIONS = [
        {
            question: "Planet manakah yang merupakan planet terpanas di Sistem Tata Surya kita?",
            options: ["Merkurius", "Venus", "Bumi", "Mars"],
            correct: 1,
            explanation: "Meskipun Merkurius paling dekat dengan Matahari, Venus adalah planet terpanas karena atmosfernya yang sangat tebal dipenuhi karbon dioksida. Ini menciptakan Efek Rumah Kaca ekstrem yang memerangkap panas hingga mencapai 465°C."
        },
        {
            question: "Di planet manakah terletak gunung berapi terbesar di Tata Surya, Olympus Mons?",
            options: ["Venus", "Bumi", "Mars", "Jupiter"],
            correct: 2,
            explanation: "Olympus Mons adalah gunung berapi raksasa yang terletak di Mars. Tingginya mencapai 22 km (tiga kali tinggi Gunung Everest di Bumi) dengan diameter dasar selebar pulau Hawaii."
        },
        {
            question: "Mengapa Uranus berwarna biru kehijauan yang khas?",
            options: [
                "Karena permukaannya dipenuhi samudra air es",
                "Karena atmosfernya kaya akan gas helium",
                "Karena pantulan langsung dari cincin esnya",
                "Karena gas metana menyerap cahaya spektrum merah"
            ],
            correct: 3,
            explanation: "Warna biru-hijau Uranus berasal dari konsentrasi gas metana di atmosfer atasnya. Metana menyerap cahaya merah dari Matahari dan memantulkan kembali cahaya biru serta hijau ke luar angkasa."
        },
        {
            question: "Planet raksasa gas terbesar di Tata Surya yang massanya melebihi gabungan seluruh planet lainnya adalah...",
            options: ["Saturnus", "Uranus", "Neptunus", "Jupiter"],
            correct: 3,
            explanation: "Jupiter adalah planet terbesar. Ukurannya begitu raksasa sehingga massanya 2,5 kali lebih besar dari gabungan massa seluruh planet lain di Tata Surya digabungkan menjadi satu."
        },
        {
            question: "Manakah planet berikut ini yang berotasi berlawanan arah (retrograde) dengan mayoritas planet lainnya?",
            options: ["Venus", "Bumi", "Mars", "Saturnus"],
            correct: 0,
            explanation: "Venus berputar searah jarum jam (retrograde), yang berarti Matahari terbit dari barat dan terbenam di timur di Venus. Hal ini berbeda dengan Bumi dan mayoritas planet lain yang berotasi berlawanan jarum jam."
        },
        {
            question: "Planet terjauh yang pertama kali ditemukan melalui perhitungan matematika sebelum teleskop mendeteksinya adalah...",
            options: ["Uranus", "Neptunus", "Pluto", "Saturnus"],
            correct: 1,
            explanation: "Neptunus ditemukan pada tahun 1846. Para astronom menghitung posisi matematisnya terlebih dahulu untuk menjelaskan anomali orbit Uranus, sebelum akhirnya teleskop memverifikasi keberadaannya secara visual."
        },
        {
            question: "Berapa lama waktu yang dibutuhkan cahaya dari Matahari untuk sampai menyentuh permukaan Bumi?",
            options: ["8 detik", "8 menit 20 detik", "30 menit", "1 jam 20 detik"],
            correct: 1,
            explanation: "Dengan jarak rata-rata Bumi-Matahari sekitar 149,6 juta km dan kecepatan cahaya 300.000 km/detik, cahaya membutuhkan waktu sekitar 8 menit dan 20 detik (500 detik) untuk menempuh perjalanan tersebut."
        },
        {
            question: "Ganymede adalah satelit alam (bulan) terbesar di Tata Surya. Planet manakah yang diorbitnya?",
            options: ["Bumi", "Mars", "Jupiter", "Saturnus"],
            correct: 2,
            explanation: "Ganymede adalah salah satu bulan Galilean yang mengitari Jupiter. Ukurannya begitu besar hingga melampaui diameter planet Merkurius dan memiliki medan magnetnya sendiri."
        },
        {
            question: "Planet yang memiliki kerapatan (densitas) begitu rendah sehingga secara teori dapat mengapung jika ditaruh di atas air adalah...",
            options: ["Merkurius", "Mars", "Saturnus", "Neptunus"],
            correct: 2,
            explanation: "Saturnus memiliki kerapatan rata-rata sekitar 0,69 g/cm³, yang lebih kecil daripada kerapatan air (1,0 g/cm³). Jadi, jika ada samudra kosmik yang cukup besar untuk menampungnya, Saturnus akan mengapung."
        },
        {
            question: "Berapa lama waktu yang dibutuhkan Merkurius untuk menyelesaikan satu putaran orbit penuh mengelilingi Matahari?",
            options: ["88 Hari Bumi", "225 Hari Bumi", "365 Hari Bumi", "687 Hari Bumi"],
            correct: 0,
            explanation: "Karena posisinya yang paling dekat dengan Matahari dan kecepatannya yang tinggi, Merkurius memiliki masa revolusi tercepat di Tata Surya, yaitu hanya 88 hari Bumi untuk menyelesaikan satu tahunnya."
        }
    ];

    // 2. Selectors
    const introCard = document.getElementById('quiz-intro');
    const playCard = document.getElementById('quiz-play-card');
    const resultsCard = document.getElementById('quiz-results');
    
    const btnStart = document.getElementById('btn-start-quiz');
    const btnNext = document.getElementById('btn-next-question');
    const btnRestart = document.getElementById('btn-restart-quiz');
    
    const progressBar = document.getElementById('quiz-progress');
    const qCurrentIndex = document.getElementById('q-current-index');
    const qTotalCount = document.getElementById('q-total-count');
    const scoreText = document.getElementById('quiz-score');
    
    const questionText = document.getElementById('question-text');
    const optionsContainer = document.getElementById('options-container');
    const explanationBox = document.getElementById('quiz-explanation-box');
    const explanationTitle = document.getElementById('explanation-title');
    const explanationTextContent = document.getElementById('explanation-text-content');
    
    const scoreFillCircle = document.getElementById('score-circle-fill');
    const scorePercentageText = document.getElementById('score-percentage');
    const resultsHeadline = document.getElementById('results-headline');
    const resultsDesc = document.getElementById('results-desc');

    // 3. States variables
    let currentIdx = 0;
    let score = 0;
    let hasAnswered = false;

    // 4. Initializer
    qTotalCount.textContent = QUIZ_QUESTIONS.length;

    function startQuiz() {
        currentIdx = 0;
        score = 0;
        hasAnswered = false;
        
        introCard.style.display = 'none';
        resultsCard.style.display = 'none';
        playCard.style.display = 'block';
        
        loadQuestion();
    }

    function loadQuestion() {
        hasAnswered = false;
        btnNext.style.display = 'none';
        explanationBox.style.display = 'none';
        
        const qData = QUIZ_QUESTIONS[currentIdx];
        
        // Progress UI Updates
        const progressPercent = ((currentIdx) / QUIZ_QUESTIONS.length) * 100;
        progressBar.style.width = `${progressPercent}%`;
        qCurrentIndex.textContent = currentIdx + 1;
        scoreText.textContent = score;

        // Render Question Text
        questionText.innerHTML = `<span style="color: var(--primary); font-family: var(--font-heading);">Q${currentIdx + 1}.</span> ${qData.question}`;

        // Render Options Buttons
        optionsContainer.innerHTML = '';
        const letters = ['A', 'B', 'C', 'D'];
        
        qData.options.forEach((option, idx) => {
            const btn = document.createElement('button');
            btn.classList.add('quiz-option-btn');
            btn.setAttribute('data-index', idx);
            
            btn.innerHTML = `
                <span><span class="option-letter">${letters[idx]}</span> ${option}</span>
                <span class="option-feedback-icon"></span>
            `;
            
            btn.addEventListener('click', () => selectOption(idx, btn));
            optionsContainer.appendChild(btn);
        });
    }

    function selectOption(selectedIdx, btnElement) {
        if (hasAnswered) return;
        hasAnswered = true;
        
        const qData = QUIZ_QUESTIONS[currentIdx];
        const correctIdx = qData.correct;
        const allOptionBtns = optionsContainer.querySelectorAll('.quiz-option-btn');

        // Apply visual classes
        if (selectedIdx === correctIdx) {
            score += 10;
            scoreText.textContent = score;
            btnElement.classList.add('correct');
            btnElement.querySelector('.option-feedback-icon').innerHTML = '<i class="fa-solid fa-circle-check" style="color: var(--success);"></i>';
            
            // Explanation Setup Correct
            explanationBox.classList.remove('incorrect-feedback');
            explanationTitle.innerHTML = '<i class="fa-solid fa-circle-check" style="color: var(--success);"></i> Jawaban Benar!';
            explanationTitle.style.color = 'var(--success)';
        } else {
            btnElement.classList.add('incorrect');
            btnElement.querySelector('.option-feedback-icon').innerHTML = '<i class="fa-solid fa-circle-xmark" style="color: var(--danger);"></i>';
            
            // Show correct answer option in green
            const correctBtn = optionsContainer.querySelector(`.quiz-option-btn[data-index="${correctIdx}"]`);
            if (correctBtn) {
                correctBtn.classList.add('correct');
                correctBtn.querySelector('.option-feedback-icon').innerHTML = '<i class="fa-solid fa-circle-check" style="color: var(--success);"></i>';
            }
            
            // Explanation Setup Incorrect
            explanationBox.classList.add('incorrect-feedback');
            explanationTitle.innerHTML = '<i class="fa-solid fa-circle-xmark" style="color: var(--danger);"></i> Jawaban Kurang Tepat';
            explanationTitle.style.color = 'var(--danger)';
        }

        // Show Explanation
        explanationTextContent.textContent = qData.explanation;
        explanationBox.style.display = 'block';

        // Disable other buttons hover styles
        allOptionBtns.forEach(btn => {
            btn.style.cursor = 'default';
        });

        // Show Next / Results button
        if (currentIdx === QUIZ_QUESTIONS.length - 1) {
            btnNext.innerHTML = 'Lihat Hasil Kuis <i class="fa-solid fa-square-poll-vertical"></i>';
        } else {
            btnNext.innerHTML = 'Pertanyaan Berikutnya <i class="fa-solid fa-arrow-right"></i>';
        }
        btnNext.style.display = 'inline-flex';
    }

    function handleNext() {
        if (currentIdx < QUIZ_QUESTIONS.length - 1) {
            currentIdx++;
            loadQuestion();
        } else {
            showResults();
        }
    }

    function showResults() {
        playCard.style.display = 'none';
        resultsCard.style.display = 'block';

        const totalPoints = QUIZ_QUESTIONS.length * 10;
        const percentage = Math.round((score / totalPoints) * 100);

        // Circular progress score animation (stroke-dasharray 440)
        const circumference = 440;
        const offset = circumference - (circumference * percentage) / 100;
        
        // Timeout to trigger transition smooth
        setTimeout(() => {
            scoreFillCircle.style.strokeDashoffset = offset;
        }, 300);

        scorePercentageText.textContent = `${percentage}%`;

        // Achievement customization
        if (percentage === 100) {
            resultsHeadline.textContent = "Kaisar Jagat Raya 👑";
            resultsHeadline.style.color = "var(--sun-color)";
            resultsDesc.textContent = `Luar biasa! Skor sempurna ${score}/${totalPoints}! Pengetahuan kosmik Anda setara dengan kecerdasan kaisar jagat raya. Anda menguasai semua detail luar angkasa dengan sempurna.`;
        } else if (percentage >= 70) {
            resultsHeadline.textContent = "Kosmonot Legendaris 🚀";
            resultsHeadline.style.color = "var(--uranus-color)";
            resultsDesc.textContent = `Hebat sekali! Skor Anda ${score}/${totalPoints} (${percentage}%). Anda memiliki pengetahuan astronomi yang sangat mendalam dan siap memimpin penjelajahan galaksi berikutnya!`;
        } else if (percentage >= 40) {
            resultsHeadline.textContent = "Peneliti Antariksa 🔬";
            resultsHeadline.style.color = "var(--earth-color)";
            resultsDesc.textContent = `Cukup baik! Skor Anda ${score}/${totalPoints} (${percentage}%). Anda sudah memahami dasar-dasar tata surya dengan baik. Terus belajar di peta interaktif untuk meningkatkan pengetahuan Anda!`;
        } else {
            resultsHeadline.textContent = "Kadet Baru Bintang 🧑‍🚀";
            resultsHeadline.style.color = "var(--mars-color)";
            resultsDesc.textContent = `Skor Anda ${score}/${totalPoints} (${percentage}%). Jangan berkecil hati! Ini adalah langkah awal Anda. Mari ulik ensiklopedia planet Tata Surya kami lagi, lalu coba kuis ini kembali!`;
        }
    }

    // 5. Action listeners configuration
    btnStart.addEventListener('click', startQuiz);
    btnNext.addEventListener('click', handleNext);
    btnRestart.addEventListener('click', startQuiz);
});
