<?php
// index.php
require_once 'includes/header.php';
$planets_db = require 'data/planets.php';
?>

<div class="intro-section text-center" style="margin-bottom: 2rem; animation: fadeIn 0.8s ease;">
    <h1 style="font-size: 2.5rem; font-family: var(--font-heading); margin-bottom: 0.5rem;">
        Jelajahi Sistem Tata Surya
    </h1>
    <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto; line-height: 1.6;">
        Klik salah satu planet pada peta orbit interaktif atau daftar sisi untuk meneliti detail astronomis mendalam, hitung berat badan, serta umur kosmik Anda!
    </p>
</div>

<!-- Interactive Orbit Map & Sidebar Layout -->
<section class="solar-system-wrapper" style="animation: fadeIn 1s ease;">
    
    <!-- Left: Solar System Map -->
    <div class="model-card glass-panel">
        <div class="model-controls">
            <button id="btn-play-pause" class="btn-icon" title="Pause/Play Orbit">
                <i class="fa-solid fa-pause"></i>
            </button>
            <button id="btn-toggle-orbits" class="btn-icon" title="Sembunyikan/Tampilkan Jalur Orbit">
                <i class="fa-solid fa-circle-dot"></i>
            </button>
        </div>

        <div class="solar-system-map">
            <!-- The Sun at the center -->
            <div class="celestial-body the-sun" data-planet="sun" title="Matahari"></div>

            <!-- Planet Orbits -->
            <?php foreach ($planets_db as $key => $planet): 
                if ($key === 'sun') continue;
                $english_name = $planet['english_name'];
            ?>
                <div class="orbit-path <?php echo $english_name; ?>-orbit">
                    <div class="orbit-container <?php echo $english_name; ?>-container">
                        <div class="planet-marker <?php echo $english_name; ?>-marker" 
                             data-planet="<?php echo $key; ?>" 
                             data-name="<?php echo $planet['name']; ?>"
                             title="<?php echo $planet['name']; ?>">
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Right: Quick List Sidebar -->
    <div class="quick-list-card glass-panel">
        <h3 class="section-title">Celestial Bodies</h3>
        <div class="planet-items-list">
            <!-- Sun -->
            <button class="planet-item-btn" data-planet="sun" style="--planet-color: var(--sun-color);">
                <div class="planet-item-info">
                    <div class="planet-dot-preview" style="background: var(--sun-color); --planet-color: var(--sun-glow);"></div>
                    <span>Matahari</span>
                </div>
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <!-- 8 Planets -->
            <?php foreach ($planets_db as $key => $planet): 
                if ($key === 'sun') continue;
                $color_var = 'var(--' . $planet['english_name'] . '-color)';
                $glow_var = 'var(--' . $planet['english_name'] . '-glow)';
            ?>
                <button class="planet-item-btn" data-planet="<?php echo $key; ?>" style="--planet-color: <?php echo $color_var; ?>;">
                    <div class="planet-item-info">
                        <div class="planet-dot-preview" style="background: <?php echo $color_var; ?>; --planet-color: <?php echo $glow_var; ?>;"></div>
                        <span><?php echo $planet['name']; ?></span>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Bottom: Detailed Information Panel -->
<section class="planet-details-section">
    <div id="planet-details-panel" class="detailed-panel glass-panel">
        
        <!-- Header Info -->
        <div class="panel-header-wrapper">
            <div class="planet-titles">
                <h2 id="detail-name">Bumi</h2>
                <p id="detail-tagline">Rumah Biru Kita yang Penuh dengan Kehidupan</p>
            </div>
            <div id="detail-badge" class="planet-badge">Planet ke-3</div>
        </div>

        <!-- Body Grid -->
        <div class="panel-body-grid">
            
            <!-- Left Panel: Text Desc & Fun Facts -->
            <div class="info-desc">
                <h3>Deskripsi Astronomis</h3>
                <p id="detail-desc">
                    Bumi adalah planet ketiga dari Matahari dan satu-satunya benda langit yang diketahui mendukung kehidupan...
                </p>

                <div class="fun-facts-card">
                    <h4><i class="fa-regular fa-lightbulb"></i> Fakta Menarik Cosmo</h4>
                    <ul id="detail-facts">
                        <li>Fakta menarik 1</li>
                        <li>Fakta menarik 2</li>
                        <li>Fakta menarik 3</li>
                    </ul>
                </div>
            </div>

            <!-- Right Panel: Physical Stats -->
            <div class="info-stats">
                <h3 style="margin-bottom: 1rem;">Karakteristik Fisik</h3>
                <div class="planet-stats-grid">
                    <div class="stat-item">
                        <div class="stat-label"><i class="fa-solid fa-arrows-left-right"></i> Diameter</div>
                        <div class="stat-value"><span id="detail-diameter">12.742</span> km</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label"><i class="fa-solid fa-sun"></i> Jarak ke Matahari</div>
                        <div class="stat-value"><span id="detail-distance">149.6 Juta</span> km</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label"><i class="fa-solid fa-weight-hanging"></i> Gravitasi</div>
                        <div class="stat-value"><span id="detail-gravity">9.8</span> m/s²</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label"><i class="fa-solid fa-arrows-spin"></i> Rotasi (1 Hari)</div>
                        <div class="stat-value" id="detail-day-length">24 Jam</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label"><i class="fa-solid fa-history"></i> Revolusi (1 Tahun)</div>
                        <div class="stat-value"><span id="detail-year-length">365.25</span> Hari Bumi</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label"><i class="fa-solid fa-thermometer-half"></i> Suhu Rata-rata</div>
                        <div class="stat-value" id="detail-temperature">15°C</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-label"><i class="fa-solid fa-moon"></i> Jumlah Bulan</div>
                        <div class="stat-value" id="detail-moons">1 Moon</div>
                    </div>
                    <div class="stat-item" style="background: var(--bg-glass); border-color: rgba(255,255,255,0.05);">
                        <div class="stat-label"><i class="fa-solid fa-scale-unbalanced-flip"></i> Skala Massa</div>
                        <div class="stat-value"><span id="detail-mass">1.0</span> × 10²⁴ kg</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Interactive Real-time Calculators (Weight & Age) -->
        <div class="interactive-calculators-section">
            
            <!-- Weight Calculator -->
            <div class="calculator-card glass-panel">
                <div class="calc-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                <h3>Kalkulator Berat Kosmik</h3>
                <p>Bagaimana gravitasi di planet ini memengaruhi berat badan Anda?</p>
                
                <div class="form-group">
                    <label for="input-weight">Berat Badan Anda di Bumi (kg)</label>
                    <div class="input-glow-wrapper">
                        <input type="number" id="input-weight" class="form-input" placeholder="Masukkan berat, misal: 60" min="1" max="500">
                    </div>
                </div>

                <div id="calc-weight-result" class="calc-result-box">
                    <div style="font-size: 0.85rem; color: var(--text-muted);">Berat Anda di <span class="calc-planet-name">Bumi</span></div>
                    <div class="result-num"><span id="weight-output">0</span> <span style="font-size: 1.1rem; font-weight: 500;">kg</span></div>
                </div>
            </div>

            <!-- Age Calculator -->
            <div class="calculator-card glass-panel">
                <div class="calc-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                <h3>Kalkulator Umur Kosmik</h3>
                <p>Berapa umur Anda di planet ini berdasarkan periode revolusinya?</p>

                <div class="form-group">
                    <label for="input-age">Umur Anda saat ini di Bumi (Tahun)</label>
                    <div class="input-glow-wrapper">
                        <input type="number" id="input-age" class="form-input" placeholder="Masukkan umur, misal: 20" min="1" max="150">
                    </div>
                </div>

                <div id="calc-age-result" class="calc-result-box">
                    <div style="font-size: 0.85rem; color: var(--text-muted);">Umur Anda di <span class="calc-planet-name">Bumi</span></div>
                    <div class="result-num"><span id="age-output">0</span> <span style="font-size: 1.1rem; font-weight: 500;">Tahun</span></div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Inject Planets JSON Database to Javascript securely -->
<script>
    const PLANETS_DATABASE = <?php echo json_encode($planets_db, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
</script>

<?php
require_once 'includes/footer.php';
?>
