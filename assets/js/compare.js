// assets/js/compare.js

document.addEventListener('DOMContentLoaded', () => {
    // 1. Selector variables
    const select1 = document.getElementById('select-planet-1');
    const select2 = document.getElementById('select-planet-2');

    // UI Element Labels
    const labelsPlanet1 = document.querySelectorAll('.label-planet-1');
    const labelsPlanet2 = document.querySelectorAll('.label-planet-2');
    
    // UI Elements Fills & Values
    const valDiameter1 = document.querySelector('.val-diameter-1');
    const valDiameter2 = document.querySelector('.val-diameter-2');
    const fillDiameter1 = document.getElementById('fill-diameter-1');
    const fillDiameter2 = document.getElementById('fill-diameter-2');

    const valDistance1 = document.querySelector('.val-distance-1');
    const valDistance2 = document.querySelector('.val-distance-2');
    const fillDistance1 = document.getElementById('fill-distance-1');
    const fillDistance2 = document.getElementById('fill-distance-2');

    const valGravity1 = document.querySelector('.val-gravity-1');
    const valGravity2 = document.querySelector('.val-gravity-2');
    const fillGravity1 = document.getElementById('fill-gravity-1');
    const fillGravity2 = document.getElementById('fill-gravity-2');

    const valMoons1 = document.querySelector('.val-moons-1');
    const valMoons2 = document.querySelector('.val-moons-2');
    const fillMoons1 = document.getElementById('fill-moons-1');
    const fillMoons2 = document.getElementById('fill-moons-2');

    const valTemp1 = document.querySelector('.val-temp-1');
    const valTemp2 = document.querySelector('.val-temp-2');
    const fillTemp1 = document.getElementById('fill-temp-1');
    const fillTemp2 = document.getElementById('fill-temp-2');

    // 2. Scientific Numerical Database for visual scale calculations
    const METRICS_MAPPING = {
        sun: {
            diameter: 1392700,
            distance: 0,
            gravity: 274.0,
            moons: 0,
            tempC: 5500
        },
        mercury: {
            diameter: 4879,
            distance: 57.9,
            gravity: 3.7,
            moons: 0,
            tempC: 167
        },
        venus: {
            diameter: 12104,
            distance: 108.2,
            gravity: 8.9,
            moons: 0,
            tempC: 465
        },
        earth: {
            diameter: 12742,
            distance: 149.6,
            gravity: 9.8,
            moons: 1,
            tempC: 15
        },
        mars: {
            diameter: 6779,
            distance: 227.9,
            gravity: 3.7,
            moons: 2,
            tempC: -65
        },
        jupiter: {
            diameter: 139820,
            distance: 778.5,
            gravity: 24.8,
            moons: 95,
            tempC: -110
        },
        saturnus: {
            diameter: 116460,
            distance: 1430,
            gravity: 10.4,
            moons: 146,
            tempC: -140
        },
        uranus: {
            diameter: 50724,
            distance: 2870,
            gravity: 8.7,
            moons: 28,
            tempC: -195
        },
        neptunus: {
            diameter: 49244,
            distance: 4500,
            gravity: 11.1,
            moons: 16,
            tempC: -200
        }
    };

    // 3. Dynamic Visual Render Function
    function updateComparison() {
        const key1 = select1.value;
        const key2 = select2.value;

        if (!PLANETS_DATABASE[key1] || !PLANETS_DATABASE[key2]) return;

        const db1 = PLANETS_DATABASE[key1];
        const db2 = PLANETS_DATABASE[key2];

        const metric1 = METRICS_MAPPING[key1];
        const metric2 = METRICS_MAPPING[key2];

        // A. Update Labels & Colors Dynamically
        labelsPlanet1.forEach(el => el.textContent = db1.name);
        labelsPlanet2.forEach(el => el.textContent = db2.name);

        fillDiameter1.style.background = `var(--${db1.english_name}-color)`;
        fillDiameter2.style.background = `var(--${db2.english_name}-color)`;
        fillDistance1.style.background = `var(--${db1.english_name}-color)`;
        fillDistance2.style.background = `var(--${db2.english_name}-color)`;
        fillGravity1.style.background = `var(--${db1.english_name}-color)`;
        fillGravity2.style.background = `var(--${db2.english_name}-color)`;
        fillMoons1.style.background = `var(--${db1.english_name}-color)`;
        fillMoons2.style.background = `var(--${db2.english_name}-color)`;
        fillTemp1.style.background = `var(--${db1.english_name}-color)`;
        fillTemp2.style.background = `var(--${db2.english_name}-color)`;

        // B. Update Display Text Values
        valDiameter1.textContent = `${db1.diameter} km`;
        valDiameter2.textContent = `${db2.diameter} km`;

        valDistance1.textContent = key1 === 'sun' ? '0 Juta km' : `${db1.distance_from_sun} km`;
        valDistance2.textContent = key2 === 'sun' ? '0 Juta km' : `${db2.distance_from_sun} km`;

        valGravity1.textContent = `${db1.gravity} m/s²`;
        valGravity2.textContent = `${db2.gravity} m/s²`;

        valMoons1.textContent = db1.moons === '0' ? 'Tidak ada' : `${db1.moons} Bulan`;
        valMoons2.textContent = db2.moons === '0' ? 'Tidak ada' : `${db2.moons} Bulan`;

        valTemp1.textContent = db1.temperature.split(' rata-rata')[0].split(' (Permukaan)')[0];
        valTemp2.textContent = db2.temperature.split(' rata-rata')[0].split(' (Permukaan)')[0];

        // C. Calculate Dynamic Scales & Apply Width Percentages
        // 1. Diameter Scale
        const maxDiameter = Math.max(metric1.diameter, metric2.diameter);
        const wDiameter1 = (metric1.diameter / maxDiameter) * 100;
        const wDiameter2 = (metric2.diameter / maxDiameter) * 100;
        fillDiameter1.style.width = `${wDiameter1}%`;
        fillDiameter2.style.width = `${wDiameter2}%`;

        // 2. Distance Scale
        const maxDistance = Math.max(metric1.distance, metric2.distance);
        // Avoid division by zero if both are sun (distance = 0)
        const wDistance1 = maxDistance > 0 ? (metric1.distance / maxDistance) * 100 : 0;
        const wDistance2 = maxDistance > 0 ? (metric2.distance / maxDistance) * 100 : 0;
        fillDistance1.style.width = `${wDistance1}%`;
        fillDistance2.style.width = `${wDistance2}%`;

        // 3. Gravity Scale
        const maxGravity = Math.max(metric1.gravity, metric2.gravity);
        const wGravity1 = (metric1.gravity / maxGravity) * 100;
        const wGravity2 = (metric2.gravity / maxGravity) * 100;
        fillGravity1.style.width = `${wGravity1}%`;
        fillGravity2.style.width = `${wGravity2}%`;

        // 4. Moons Scale
        const maxMoons = Math.max(metric1.moons, metric2.moons);
        const wMoons1 = maxMoons > 0 ? (metric1.moons / maxMoons) * 100 : 0;
        const wMoons2 = maxMoons > 0 ? (metric2.moons / maxMoons) * 100 : 0;
        fillMoons1.style.width = `${wMoons1}%`;
        fillMoons2.style.width = `${wMoons2}%`;

        // 5. Temperature Scale in Kelvin (absolute ratio for negatives)
        const tempK1 = metric1.tempC + 273.15;
        const tempK2 = metric2.tempC + 273.15;
        const maxTempK = Math.max(tempK1, tempK2);
        const wTemp1 = (tempK1 / maxTempK) * 100;
        const wTemp2 = (tempK2 / maxTempK) * 100;
        fillTemp1.style.width = `${wTemp1}%`;
        fillTemp2.style.width = `${wTemp2}%`;
    }

    // 4. Setup listeners & trigger initial load
    select1.addEventListener('change', updateComparison);
    select2.addEventListener('change', updateComparison);

    // Initial render
    setTimeout(updateComparison, 200);
});
