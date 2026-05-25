// assets/js/solar.js

document.addEventListener('DOMContentLoaded', () => {
    // 1. Selector variables
    const planetMarkers = document.querySelectorAll('.planet-marker, .the-sun');
    const planetListButtons = document.querySelectorAll('.planet-item-btn');
    const playPauseBtn = document.getElementById('btn-play-pause');
    const toggleOrbitsBtn = document.getElementById('btn-toggle-orbits');
    const orbitContainers = document.querySelectorAll('.orbit-container');
    const orbitPaths = document.querySelectorAll('.orbit-path');
    
    // Panel Selectors
    const detailsPanel = document.getElementById('planet-details-panel');
    const dName = document.getElementById('detail-name');
    const dTagline = document.getElementById('detail-tagline');
    const dBadge = document.getElementById('detail-badge');
    const dDesc = document.getElementById('detail-desc');
    const dFacts = document.getElementById('detail-facts');
    const dDiameter = document.getElementById('detail-diameter');
    const dDistance = document.getElementById('detail-distance');
    const dGravity = document.getElementById('detail-gravity');
    const dDayLength = document.getElementById('detail-day-length');
    const dYearLength = document.getElementById('detail-year-length');
    const dTemperature = document.getElementById('detail-temperature');
    const dMoons = document.getElementById('detail-moons');
    const dMass = document.getElementById('detail-mass');
    
    // Calculator Selectors
    const inputWeight = document.getElementById('input-weight');
    const outputWeight = document.getElementById('weight-output');
    const inputAge = document.getElementById('input-age');
    const outputAge = document.getElementById('age-output');
    const calcPlanetNames = document.querySelectorAll('.calc-planet-name');
    const weightResultBox = document.getElementById('calc-weight-result');
    const ageResultBox = document.getElementById('calc-age-result');

    // Current State variables
    let selectedPlanetKey = 'earth';
    let isOrbitPaused = false;
    let isOrbitHidden = false;

    // 2. Load Planet Information Dynamic Function
    function selectPlanet(planetKey) {
        if (!PLANETS_DATABASE || !PLANETS_DATABASE[planetKey]) return;
        
        selectedPlanetKey = planetKey;
        const data = PLANETS_DATABASE[planetKey];
        
        // Setup CSS custom variable styles dynamically for theme color glow
        const root = document.documentElement;
        root.style.setProperty('--accent-color', `var(--${data.english_name}-color)`);
        root.style.setProperty('--accent-glow-card', `var(--${data.english_name}-glow)`);
        root.style.setProperty('--accent-gradient', data.color_gradient);

        // Update Text Fields
        dName.textContent = data.name;
        dTagline.textContent = data.tagline;
        dDesc.textContent = data.description;
        dDiameter.textContent = data.diameter;
        dDistance.textContent = data.distance_from_sun;
        dGravity.textContent = data.gravity;
        dDayLength.textContent = data.day_length;
        dTemperature.textContent = data.temperature;
        dMoons.textContent = data.moons === '0' ? 'Tidak ada' : `${data.moons} Bulan`;
        dMass.textContent = data.mass;

        // Custom Orbit year formatting
        if (planetKey === 'sun') {
            dBadge.textContent = 'Pusat Tata Surya';
            dYearLength.textContent = 'Bintang (Pusat)';
        } else {
            // Find planet order
            const orderKeys = Object.keys(PLANETS_DATABASE).filter(k => k !== 'sun');
            const planetIdx = orderKeys.indexOf(planetKey) + 1;
            dBadge.textContent = `Planet ke-${planetIdx}`;
            
            // Year length
            dYearLength.textContent = planetKey === 'mercury' || planetKey === 'venus' || planetKey === 'earth' || planetKey === 'mars'
                ? `${data.year_length} Hari`
                : `${data.year_length.split(' (')[1].replace(')', '')}`;
        }

        // Facts Generation
        dFacts.innerHTML = '';
        data.facts.forEach(fact => {
            const li = document.createElement('li');
            li.textContent = fact;
            dFacts.appendChild(li);
        });

        // Set visual selections
        planetMarkers.forEach(el => {
            el.classList.remove('active');
            if (el.getAttribute('data-planet') === planetKey) {
                el.classList.add('active');
            }
        });

        planetListButtons.forEach(btn => {
            btn.classList.remove('active');
            if (btn.getAttribute('data-planet') === planetKey) {
                btn.classList.add('active');
            }
        });

        // Show panel
        detailsPanel.classList.add('show');

        // Update Calculator labels & recalculate
        calcPlanetNames.forEach(span => span.textContent = data.name);
        calculateWeight();
        calculateAge();
    }

    // 3. Calculator Calculations Logic
    function calculateWeight() {
        const weightEarth = parseFloat(inputWeight.value);
        if (isNaN(weightEarth) || weightEarth <= 0) {
            outputWeight.textContent = '0';
            weightResultBox.classList.remove('active');
            return;
        }

        const data = PLANETS_DATABASE[selectedPlanetKey];
        const ratio = parseFloat(data.gravity_ratio);
        const result = (weightEarth * ratio).toFixed(1);
        
        outputWeight.textContent = result;
        weightResultBox.classList.add('active');
    }

    function calculateAge() {
        const ageEarth = parseFloat(inputAge.value);
        if (isNaN(ageEarth) || ageEarth <= 0) {
            outputAge.textContent = '0';
            ageResultBox.classList.remove('active');
            return;
        }

        const data = PLANETS_DATABASE[selectedPlanetKey];
        if (selectedPlanetKey === 'sun') {
            outputAge.textContent = 'Abadi';
            ageResultBox.classList.add('active');
            return;
        }

        // Calculate age relative to Earth days: Earth standard year is 365.25 days.
        let orbitPeriodInEarthDays = parseFloat(data.year_length);
        
        // For Jupiter, Saturn, Uranus, Neptune: we parsed e.g. "4.333 (11,8 Tahun Bumi)". 
        // Let's get the absolute days, which is the first number in the string
        if (selectedPlanetKey === 'jupiter' || selectedPlanetKey === 'saturnus' || selectedPlanetKey === 'uranus' || selectedPlanetKey === 'neptunus') {
            // Clean up dot from thousands formatting in the database string
            let cleanedPeriod = data.year_length.split(' (')[0].replace(/\./g, '');
            orbitPeriodInEarthDays = parseFloat(cleanedPeriod);
        }

        const earthTotalDays = ageEarth * 365.25;
        const ageOnPlanet = (earthTotalDays / orbitPeriodInEarthDays).toFixed(2);

        outputAge.textContent = ageOnPlanet;
        ageResultBox.classList.add('active');
    }

    // 4. Listeners configuration
    planetMarkers.forEach(el => {
        el.addEventListener('click', () => {
            const pk = el.getAttribute('data-planet');
            selectPlanet(pk);
            // Scroll smoothly to details panel
            detailsPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    planetListButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const pk = btn.getAttribute('data-planet');
            selectPlanet(pk);
            // Scroll smoothly to details panel
            detailsPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Inputs listeners
    inputWeight.addEventListener('input', calculateWeight);
    inputAge.addEventListener('input', calculateAge);

    // Orbit speed pause/play toggle
    playPauseBtn.addEventListener('click', () => {
        isOrbitPaused = !isOrbitPaused;
        const icon = playPauseBtn.querySelector('i');
        
        orbitContainers.forEach(container => {
            if (isOrbitPaused) {
                container.classList.add('paused');
            } else {
                container.classList.remove('paused');
            }
        });

        if (isOrbitPaused) {
            icon.classList.remove('fa-pause');
            icon.classList.add('fa-play');
            playPauseBtn.setAttribute('title', 'Play Orbit');
        } else {
            icon.classList.remove('fa-play');
            icon.classList.add('fa-pause');
            playPauseBtn.setAttribute('title', 'Pause Orbit');
        }
    });

    // Orbit path visibility toggle
    toggleOrbitsBtn.addEventListener('click', () => {
        isOrbitHidden = !isOrbitHidden;
        const icon = toggleOrbitsBtn.querySelector('i');

        orbitPaths.forEach(path => {
            if (isOrbitHidden) {
                path.style.borderStyle = 'none';
            } else {
                path.style.borderStyle = 'dashed';
            }
        });

        if (isOrbitHidden) {
            icon.classList.remove('fa-circle-dot');
            icon.classList.add('fa-circle');
            toggleOrbitsBtn.setAttribute('title', 'Tampilkan Jalur Orbit');
        } else {
            icon.classList.remove('fa-circle');
            icon.classList.add('fa-circle-dot');
            toggleOrbitsBtn.setAttribute('title', 'Sembunyikan Jalur Orbit');
        }
    });

    // Init Earth as default planet info on load
    setTimeout(() => {
        selectPlanet('earth');
    }, 200);
});
