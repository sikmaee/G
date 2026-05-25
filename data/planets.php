<?php
// data/planets.php

return [
    'sun' => [
        'name' => 'Matahari',
        'english_name' => 'sun',
        'tagline' => 'Jantung dari Sistem Tata Surya Kita',
        'description' => 'Matahari adalah bintang di pusat Tata Surya. Ia adalah bola plasma panas yang hampir sempurna, dipanaskan hingga membara oleh reaksi fusi nuklir di intinya. Matahari memancarkan energi tersebut dalam bentuk cahaya, inframerah, dan radiasi ultraviolet, yang merupakan sumber energi terpenting bagi kehidupan di Bumi.',
        'distance_from_sun' => '0',
        'diameter' => '1.392.700',
        'mass' => '1.989.000',
        'gravity' => '274',
        'gravity_ratio' => 27.9,
        'year_length' => 'N/A',
        'day_length' => '25-35 Hari Bumi (Rotasi)',
        'temperature' => '5.500°C (Permukaan) s/d 15.000.000°C (Inti)',
        'moons' => '0',
        'color' => '#ffcc00',
        'color_gradient' => 'radial-gradient(circle, #ffe066 0%, #ff9900 70%, #ff3300 100%)',
        'facts' => [
            'Massa Matahari mencakup sekitar 99.86% dari total massa seluruh Tata Surya.',
            'Cahaya Matahari membutuhkan waktu sekitar 8 menit dan 20 detik untuk sampai ke Bumi.',
            'Di dalam inti Matahari, terjadi fusi 600 juta ton hidrogen menjadi helium setiap detiknya.'
        ]
    ],
    'mercury' => [
        'name' => 'Merkurius',
        'english_name' => 'mercury',
        'tagline' => 'Planet Terkecil dan Terdekat dari Matahari',
        'description' => 'Merkurius adalah planet terkecil di Tata Surya dan yang paling dekat dengan Matahari. Karena jaraknya yang sangat dekat, planet ini mengalami fluktuasi suhu yang paling ekstrem di Tata Surya, berkisar dari sangat panas di siang hari hingga sangat dingin membeku di malam hari.',
        'distance_from_sun' => '57,9 Juta',
        'diameter' => '4.879',
        'mass' => '0,33',
        'gravity' => '3,7',
        'gravity_ratio' => 0.38,
        'year_length' => '88', // dalam hari bumi
        'day_length' => '59 Hari Bumi',
        'temperature' => '-180°C hingga 430°C',
        'moons' => '0',
        'color' => '#a5a5a5',
        'color_gradient' => 'linear-gradient(135deg, #e0e0e0 0%, #8a8a8a 50%, #4a4a4a 100%)',
        'facts' => [
            'Satu tahun di Merkurius hanya berlangsung selama 88 hari Bumi.',
            'Meskipun paling dekat dengan Matahari, Merkurius bukanlah planet terpanas (Venus lebih panas karena efek rumah kaca).',
            'Merkurius memiliki permukaan yang sangat mirip dengan Bulan kita, penuh dengan kawah tabrakan meteorit.'
        ]
    ],
    'venus' => [
        'name' => 'Venus',
        'english_name' => 'venus',
        'tagline' => 'Planet Terpanas dengan Efek Rumah Kaca Ekstrem',
        'description' => 'Venus adalah planet kedua dari Matahari. Sering disebut sebagai "kembaran" Bumi karena ukuran dan massanya yang mirip. Namun, atmosfer Venus sangat tebal dan beracun, didominasi karbon dioksida yang memerangkap panas matahari dalam efek rumah kaca tak terkendali, menjadikannya planet terpanas di Tata Surya.',
        'distance_from_sun' => '108,2 Juta',
        'diameter' => '12.104',
        'mass' => '4,87',
        'gravity' => '8,9',
        'gravity_ratio' => 0.90,
        'year_length' => '225',
        'day_length' => '243 Hari Bumi',
        'temperature' => '465°C rata-rata',
        'moons' => '0',
        'color' => '#e28743',
        'color_gradient' => 'linear-gradient(135deg, #ffd166 0%, #f48c06 50%, #d00000 100%)',
        'facts' => [
            'Venus berputar searah jarum jam (retrograde), berlawanan arah dengan sebagian besar planet lain.',
            'Satu hari di Venus (rotasi) lebih lama dibandingkan satu tahunnya (revolusi mengelilingi matahari).',
            'Tekanan atmosfer di permukaan Venus 90 kali lebih kuat daripada di Bumi, setara dengan tekanan di kedalaman 1 km di bawah laut Bumi.'
        ]
    ],
    'earth' => [
        'name' => 'Bumi',
        'english_name' => 'earth',
        'tagline' => 'Rumah Biru Kita yang Penuh dengan Kehidupan',
        'description' => 'Bumi adalah planet ketiga dari Matahari dan satu-satunya benda langit yang diketahui mendukung kehidupan. Atmosfer Bumi kaya akan nitrogen dan oksigen, dan permukaannya unik karena memiliki air dalam bentuk cair di samudra luas, yang merupakan kunci utama bagi kelangsungan ekosistem biologis.',
        'distance_from_sun' => '149,6 Juta',
        'diameter' => '12.742',
        'mass' => '5,97',
        'gravity' => '9,8',
        'gravity_ratio' => 1.0,
        'year_length' => '365,25',
        'day_length' => '24 Jam',
        'temperature' => '-89°C hingga 58°C',
        'moons' => '1',
        'color' => '#2b82c9',
        'color_gradient' => 'linear-gradient(135deg, #4ea8de 0%, #0077b6 50%, #03045e 100%)',
        'facts' => [
            'Sekitar 71% permukaan Bumi ditutupi oleh air, sementara 29% sisanya adalah daratan.',
            'Atmosfer Bumi melindungi kita dari meteor berbahaya dan radiasi ultraviolet matahari.',
            'Bumi adalah satu-satunya planet di Tata Surya yang nama Inggrisnya ("Earth") tidak diambil dari mitologi Yunani atau Romawi.'
        ]
    ],
    'mars' => [
        'name' => 'Mars',
        'english_name' => 'mars',
        'tagline' => 'Planet Merah Berdebu dengan Gunung Api Terbesar',
        'description' => 'Mars adalah planet keempat dari Matahari dan planet terkecil kedua. Permukaannya berwarna merah karena melimpahnya zat besi oksida (karat) di tanahnya. Mars memiliki atmosfer yang tipis, kawah-kawah kuno, lembah raksasa, dan gunung berapi terbesar di Tata Surya (Olympus Mons).',
        'distance_from_sun' => '227,9 Juta',
        'diameter' => '6.779',
        'mass' => '0,642',
        'gravity' => '3,7',
        'gravity_ratio' => 0.38,
        'year_length' => '687',
        'day_length' => '24,6 Jam',
        'temperature' => '-153°C hingga 20°C',
        'moons' => '2 (Phobos & Deimos)',
        'color' => '#e05638',
        'color_gradient' => 'linear-gradient(135deg, #ff7a5a 0%, #e05638 50%, #9e2a1b 100%)',
        'facts' => [
            'Gunung Olympus Mons di Mars memiliki tinggi 22 km, tiga kali lebih tinggi dari Gunung Everest di Bumi.',
            'Para ilmuwan menemukan bukti kuat adanya aliran air cair di masa lalu Mars, memicu misi eksplorasi kehidupan purba.',
            'Mars memiliki dua bulan kecil berbentuk mirip kentang, yang diduga merupakan asteroid yang terperangkap gravitasi Mars.'
        ]
    ],
    'jupiter' => [
        'name' => 'Jupiter',
        'english_name' => 'jupiter',
        'tagline' => 'Planet Gas Raksasa Pelindung Tata Surya',
        'description' => 'Jupiter adalah planet terbesar di Tata Surya, dengan massa lebih dari dua kali lipat gabungan seluruh planet lainnya. Sebagai raksasa gas, Jupiter tidak memiliki permukaan padat yang jelas. Atmosfernya dipenuhi badai raksasa yang berputar selama ratusan tahun, yang paling terkenal adalah Bintik Merah Raksasa (Great Red Spot).',
        'distance_from_sun' => '778,5 Juta',
        'diameter' => '139.820',
        'mass' => '1.898',
        'gravity' => '24,8',
        'gravity_ratio' => 2.53,
        'year_length' => '4.333 (11,8 Tahun Bumi)',
        'day_length' => '9,9 Jam',
        'temperature' => '-110°C rata-rata',
        'moons' => '95 (Termasuk Io, Europa, Ganymede, Callisto)',
        'color' => '#d4a373',
        'color_gradient' => 'linear-gradient(135deg, #f5ebe0 0%, #d4a373 50%, #a26a38 100%)',
        'facts' => [
            'Bintik Merah Raksasa di Jupiter adalah badai kolosal yang ukurannya lebih besar dari planet Bumi kita sendiri.',
            'Jupiter memiliki rotasi tercepat di antara semua planet, menyelesaikan satu putaran penuh hanya dalam waktu 9,9 jam.',
            'Bulan terbesarnya, Ganymede, adalah bulan terbesar di Tata Surya, bahkan ukurannya lebih besar daripada planet Merkurius.'
        ]
    ],
    'saturnus' => [
        'name' => 'Saturnus',
        'english_name' => 'saturnus',
        'tagline' => 'Permata Tata Surya dengan Sistem Cincin Raksasa',
        'description' => 'Saturnus adalah planet keenam dari Matahari dan planet terbesar kedua. Planet ini sangat ikonik karena sistem cincinnya yang menakjubkan, yang sebagian besar terdiri dari partikel es, debu berbatu, dan sisa tabrakan komet atau bulan purba. Seperti Jupiter, Saturnus adalah raksasa gas dengan kerapatan yang sangat rendah.',
        'distance_from_sun' => '1,43 Miliar',
        'diameter' => '116.460',
        'mass' => '568',
        'gravity' => '10,4',
        'gravity_ratio' => 1.06,
        'year_length' => '10.759 (29,5 Tahun Bumi)',
        'day_length' => '10,7 Jam',
        'temperature' => '-140°C rata-rata',
        'moons' => '146 (Termasuk Titan & Enceladus)',
        'color' => '#e9c46a',
        'color_gradient' => 'linear-gradient(135deg, #f4e285 0%, #e9c46a 50%, #f4a261 100%)',
        'facts' => [
            'Saturnus adalah planet dengan kerapatan terendah; jika ada samudra yang cukup besar untuk menampungnya, planet ini akan mengapung di atas air.',
            'Sistem cincin Saturnus sangat luas (lebar mencapai 282.000 km) namun sangat tipis, dengan ketebalan rata-rata hanya sekitar 10 meter.',
            'Bulan terbesarnya, Titan, memiliki atmosfer yang tebal dan danau cair hidrokarbon (metana/etana) di permukaannya.'
        ]
    ],
    'uranus' => [
        'name' => 'Uranus',
        'english_name' => 'uranus',
        'tagline' => 'Raksasa Es Misterius yang Berotasi Miring',
        'description' => 'Uranus adalah planet ketujuh dari Matahari. Ia diklasifikasikan sebagai "raksasa es" karena memiliki inti padat yang diselimuti oleh mantel air, amonia, dan metana beku. Warna biru-hijau yang cantik pada Uranus berasal dari gas metana di atmosfernya yang menyerap cahaya merah dari Matahari.',
        'distance_from_sun' => '2,87 Miliar',
        'diameter' => '50.724',
        'mass' => '86,8',
        'gravity' => '8,7',
        'gravity_ratio' => 0.89,
        'year_length' => '30.687 (84 Tahun Bumi)',
        'day_length' => '17,2 Jam',
        'temperature' => '-224°C rata-rata',
        'moons' => '28 (Termasuk Titania & Oberon)',
        'color' => '#4ea8de',
        'color_gradient' => 'linear-gradient(135deg, #ade8f4 0%, #4ea8de 50%, #0077b6 100%)',
        'facts' => [
            'Uranus adalah satu-satunya planet yang berotasi hampir miring 98 derajat, sehingga seolah-olah ia "menggelinding" saat mengitari Matahari.',
            'Atmosfer Uranus adalah tempat terdingin di Tata Surya, dengan suhu minimum mencapai -224,2°C.',
            'Sama seperti Saturnus, Uranus juga memiliki sistem cincin tipis gelap berjumlah 13 cincin yang vertikal.'
        ]
    ],
    'neptunus' => [
        'name' => 'Neptunus',
        'english_name' => 'neptunus',
        'tagline' => 'Raksasa Biru yang Berangin Kencang di Ujung Tata Surya',
        'description' => 'Neptunus adalah planet kedelapan dan terjauh dari Matahari. Planet raksasa es ini memiliki warna biru tua yang sangat pekat. Neptunus adalah planet paling berangin di Tata Surya, dengan kecepatan angin supasonik yang dapat menyapu awan gas beku hingga lebih dari 2.000 km/jam.',
        'distance_from_sun' => '4,5 Miliar',
        'diameter' => '49.244',
        'mass' => '102',
        'gravity' => '11,1',
        'gravity_ratio' => 1.13,
        'year_length' => '60.190 (164,8 Tahun Bumi)',
        'day_length' => '16 Jam',
        'temperature' => '-200°C rata-rata',
        'moons' => '16 (Termasuk Triton)',
        'color' => '#0077b6',
        'color_gradient' => 'linear-gradient(135deg, #90e0ef 0%, #0077b6 50%, #03045e 100%)',
        'facts' => [
            'Sejak ditemukan pada tahun 1846, Neptunus baru menyelesaikan satu putaran orbit penuh mengelilingi Matahari pada tahun 2011.',
            'Neptunus tidak ditemukan melalui teleskop secara langsung, melainkan dihitung secara matematis terlebih dahulu karena adanya anomali orbit Uranus.',
            'Bulan terbesarnya, Triton, berputar berlawanan arah dengan arah rotasi Neptunus (retrograde orbit) dan perlahan mendekati planet tersebut.'
        ]
    ]
];
