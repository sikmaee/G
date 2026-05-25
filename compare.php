<?php
// compare.php
require_once 'includes/header.php';
$planets_db = require 'data/planets.php';
?>

<div class="intro-section text-center" style="margin-bottom: 2rem; animation: fadeIn 0.8s ease;">
    <h1 style="font-size: 2.5rem; font-family: var(--font-heading); margin-bottom: 0.5rem;">
        Bandingkan Karakteristik Planet
    </h1>
    <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto; line-height: 1.6;">
        Pilih dua planet di bawah ini untuk melihat komparasi visual langsung tentang ukuran, jarak, gravitasi, jumlah satelit, hingga suhunya secara berdampingan!
    </p>
</div>

<div class="compare-container" style="animation: fadeIn 1s ease;">
    
    <!-- Selectors Card -->
    <div class="glass-panel" style="padding: 1.5rem;">
        <div class="compare-selectors-grid">
            
            <!-- Planet 1 Dropdown -->
            <div class="select-custom-wrapper">
                <select id="select-planet-1" class="select-custom">
                    <?php foreach ($planets_db as $key => $planet): ?>
                        <option value="<?php echo $key; ?>" <?php echo $key === 'earth' ? 'selected' : ''; ?>>
                            <?php echo $planet['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- VS Divider -->
            <div class="compare-versus-divider">
                <i class="fa-solid fa-bolt"></i> VS
            </div>

            <!-- Planet 2 Dropdown -->
            <div class="select-custom-wrapper">
                <select id="select-planet-2" class="select-custom">
                    <?php foreach ($planets_db as $key => $planet): ?>
                        <option value="<?php echo $key; ?>" <?php echo $key === 'mars' ? 'selected' : ''; ?>>
                            <?php echo $planet['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>
    </div>

    <!-- Comparative Dashboard Results -->
    <div id="comparison-dashboard" class="comparison-results-panel">
        
        <!-- 1. Diameter Comparison -->
        <div class="comparison-row glass-panel">
            <div class="comparison-header">
                <div class="comp-title"><i class="fa-solid fa-arrows-left-right"></i> Diameter Planet (Ukuran)</div>
            </div>
            <div class="comparison-visual-bar">
                
                <!-- Left (Planet 1) -->
                <div class="comp-bar-container comp-bar-left">
                    <span class="comp-planet-label label-planet-1">Bumi</span>
                    <span class="comp-value-display val-diameter-1">12.742 km</span>
                    <div class="comp-progress-track">
                        <div id="fill-diameter-1" class="comp-progress-fill bg-planet-1" style="background: var(--earth-color); width: 0%;"></div>
                    </div>
                </div>

                <!-- Right (Planet 2) -->
                <div class="comp-bar-container comp-bar-right">
                    <span class="comp-planet-label label-planet-2">Mars</span>
                    <span class="comp-value-display val-diameter-2">6.779 km</span>
                    <div class="comp-progress-track">
                        <div id="fill-diameter-2" class="comp-progress-fill bg-planet-2" style="background: var(--mars-color); width: 0%;"></div>
                    </div>
                </div>

            </div>
        </div>

        <!-- 2. Jarak ke Matahari Comparison -->
        <div class="comparison-row glass-panel">
            <div class="comparison-header">
                <div class="comp-title"><i class="fa-solid fa-sun"></i> Jarak Rata-rata ke Matahari</div>
            </div>
            <div class="comparison-visual-bar">
                
                <!-- Left (Planet 1) -->
                <div class="comp-bar-container comp-bar-left">
                    <span class="comp-planet-label label-planet-1">Bumi</span>
                    <span class="comp-value-display val-distance-1">149.6 Juta km</span>
                    <div class="comp-progress-track">
                        <div id="fill-distance-1" class="comp-progress-fill bg-planet-1" style="background: var(--earth-color); width: 0%;"></div>
                    </div>
                </div>

                <!-- Right (Planet 2) -->
                <div class="comp-bar-container comp-bar-right">
                    <span class="comp-planet-label label-planet-2">Mars</span>
                    <span class="comp-value-display val-distance-2">227.9 Juta km</span>
                    <div class="comp-progress-track">
                        <div id="fill-distance-2" class="comp-progress-fill bg-planet-2" style="background: var(--mars-color); width: 0%;"></div>
                    </div>
                </div>

            </div>
        </div>

        <!-- 3. Gravitasi Comparison -->
        <div class="comparison-row glass-panel">
            <div class="comparison-header">
                <div class="comp-title"><i class="fa-solid fa-weight-hanging"></i> Gaya Gravitasi Permukaan</div>
            </div>
            <div class="comparison-visual-bar">
                
                <!-- Left (Planet 1) -->
                <div class="comp-bar-container comp-bar-left">
                    <span class="comp-planet-label label-planet-1">Bumi</span>
                    <span class="comp-value-display val-gravity-1">9.8 m/s²</span>
                    <div class="comp-progress-track">
                        <div id="fill-gravity-1" class="comp-progress-fill bg-planet-1" style="background: var(--earth-color); width: 0%;"></div>
                    </div>
                </div>

                <!-- Right (Planet 2) -->
                <div class="comp-bar-container comp-bar-right">
                    <span class="comp-planet-label label-planet-2">Mars</span>
                    <span class="comp-value-display val-gravity-2">3.7 m/s²</span>
                    <div class="comp-progress-track">
                        <div id="fill-gravity-2" class="comp-progress-fill bg-planet-2" style="background: var(--mars-color); width: 0%;"></div>
                    </div>
                </div>

            </div>
        </div>

        <!-- 4. Jumlah Satelit Alami (Bulan) Comparison -->
        <div class="comparison-row glass-panel">
            <div class="comparison-header">
                <div class="comp-title"><i class="fa-solid fa-moon"></i> Jumlah Satelit Alami (Bulan)</div>
            </div>
            <div class="comparison-visual-bar">
                
                <!-- Left (Planet 1) -->
                <div class="comp-bar-container comp-bar-left">
                    <span class="comp-planet-label label-planet-1">Bumi</span>
                    <span class="comp-value-display val-moons-1">1 Bulan</span>
                    <div class="comp-progress-track">
                        <div id="fill-moons-1" class="comp-progress-fill bg-planet-1" style="background: var(--earth-color); width: 0%;"></div>
                    </div>
                </div>

                <!-- Right (Planet 2) -->
                <div class="comp-bar-container comp-bar-right">
                    <span class="comp-planet-label label-planet-2">Mars</span>
                    <span class="comp-value-display val-moons-2">2 Bulan</span>
                    <div class="comp-progress-track">
                        <div id="fill-moons-2" class="comp-progress-fill bg-planet-2" style="background: var(--mars-color); width: 0%;"></div>
                    </div>
                </div>

            </div>
        </div>

        <!-- 5. Suhu Rata-rata Comparison -->
        <div class="comparison-row glass-panel">
            <div class="comparison-header">
                <div class="comp-title"><i class="fa-solid fa-thermometer-half"></i> Suhu Permukaan Rata-rata</div>
            </div>
            <div class="comparison-visual-bar">
                
                <!-- Left (Planet 1) -->
                <div class="comp-bar-container comp-bar-left">
                    <span class="comp-planet-label label-planet-1">Bumi</span>
                    <span class="comp-value-display val-temp-1">15°C</span>
                    <div class="comp-progress-track">
                        <div id="fill-temp-1" class="comp-progress-fill bg-planet-1" style="background: var(--earth-color); width: 0%;"></div>
                    </div>
                </div>

                <!-- Right (Planet 2) -->
                <div class="comp-bar-container comp-bar-right">
                    <span class="comp-planet-label label-planet-2">Mars</span>
                    <span class="comp-value-display val-temp-2">-65°C</span>
                    <div class="comp-progress-track">
                        <div id="fill-temp-2" class="comp-progress-fill bg-planet-2" style="background: var(--mars-color); width: 0%;"></div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

<!-- Inject Planets JSON Database to JS securely -->
<script>
    const PLANETS_DATABASE = <?php echo json_encode($planets_db, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
</script>

<?php
require_once 'includes/footer.php';
?>
