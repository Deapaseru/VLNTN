<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Kenangan Cinta - Hadiah Valentine Khusus</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif; /* Tipografi modern, nyaman */
            background: linear-gradient(to bottom, #f5e6e8, #ffe4e1); /* Krem dan pink pastel */
            color: #8b4513; /* Merah marun */
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            text-align: center;
        }
        .section {
            opacity: 0;
            transform: translateY(50px);
            transition: all 1s ease;
            margin-bottom: 50px;
        }
        .section.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .message {
            font-size: 1.5em;
            line-height: 1.6;
            margin: 20px 0;
        }
        .button {
            background: #ffb6c1; /* Pink pastel */
            color: #8b4513;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 1.2em;
            transition: background 0.3s;
        }
        .button:hover {
            background: #ff69b4;
        }
        .hidden {
            display: none;
        }
        .surprise {
            background: #ffe4e1;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .memory {
            display: inline-block;
            margin: 10px;
            padding: 10px;
            background: #f5e6e8;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .memory:hover {
            transform: scale(1.05);
        }
        /* Animasi halus */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .fade-in {
            animation: fadeIn 2s ease-in-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Halaman Pembuka -->
        <div class="section visible">
            <h1 class="fade-in">Selamat Datang di Ruang Kenangan Kita</h1>
            <p class="message fade-in">Ada sesuatu yang tersembunyi di sini, hanya untukmu. Sebuah kotak hadiah perasaan yang tak bisa dibungkus kertas, tapi penuh kehangatan. Klik untuk mulai membukanya, satu per satu... 😊</p>
            <button class="button" onclick="nextSection(1)">Mulai Membuka Hadiah</button>
        </div>

        <!-- Section 1: Cerita Perjalanan Cinta -->
        <div class="section" id="section1">
            <h2>Perjalanan Kita dari Awal</h2>
            <p class="message">Ingat pertama kali kita bertemu? Kamu dengan senyum malu-malu di kafe itu, aku yang hampir tersandung karena terlalu fokus padamu. Dari obrolan random tentang hobi, sampai malam-malam curhat di telepon. Sekarang, setelah sekian lama, perjalanan ini terasa seperti petualangan yang tak pernah aku bayangkan. Kamu bikin hidupku lebih berwarna, meski kadang kita ribut karena aku lupa hari ulang tahunmu. 😂</p>
            <button class="button" onclick="nextSection(2)">Lanjut ke Momen Bermakna</button>
        </div>

        <!-- Section 2: Momen Sederhana -->
        <div class="section" id="section2">
            <h2>Momen-Momen Kecil yang Bermakna</h2>
            <p class="message">Bukan yang besar-besar, tapi yang bikin aku tersenyum tiap ingat. Seperti pagi hari kamu bikin kopi untukku tanpa diminta, atau kita jalan-jalan di taman sambil makan es krim murah. Atau malam itu, kita nonton film horror dan kamu pegang tanganku erat-erat karena takut. Nostalgia banget, ya? Hal-hal sederhana ini yang bikin aku rindu saat kita jauh.</p>
            <div class="memory" onclick="alert('Kenangan: Kamu selalu bilang aku lucu saat marah. 😘')">Klik untuk kenangan lucu</div>
            <div class="memory" onclick="alert('Kenangan: Jalan-jalan tanpa tujuan, tapi selalu seru.')">Klik untuk momen hangat</div>
            <button class="button" onclick="nextSection(3)">Lanjut ke Hal yang Kusukai</button>
        </div>

        <!-- Section 3: Hal yang Disukai -->
        <div class="section" id="section3">
            <h2>Hal-Hal yang Kusukai dari Dirimu</h2>
            <p class="message">Aku suka cara kamu tertawa lepas saat dengar lelucon bodohku. Suka juga bagaimana kamu selalu ada saat aku butuh, tanpa banyak kata. Dan diam-diam, aku suka aroma parfum kesukaanmu yang bikin aku tenang. Kamu bikin aku jadi orang yang lebih baik, meski kadang aku masih bandel. Terima kasih ya, karena menerima aku apa adanya.</p>
            <button class="button" onclick="nextSection(4)">Lanjut ke Pesan Tulus</button>
        </div>

        <!-- Section 4: Pesan Tulus -->
        <div class="section" id="section4">
            <h2>Dari Hati ke Hati</h2>
            <p class="message">Valentine ini bukan cuma hari, tapi pengingat bahwa aku sayang banget sama kamu. Hidup tanpa kamu? Bayangin aja serem. Aku janji bakal terus bikin kamu bahagia, meski kadang aku lupa bawa payung saat hujan. Kamu adalah hadiah terbesarku. I love you, lebih dari kata-kata bisa ungkapkan. 💕</p>
            <p class="message">Scroll ke bawah untuk kejutan terakhir... atau klik tombol rahasia di bawah ini.</p>
            <button class="button hidden" id="secretBtn" onclick="showSurprise()">Tombol Rahasia</button>
        </div>

        <!-- Surprise Section -->
        <div class="section hidden" id="surprise">
            <div class="surprise">
                <h2>Kejutan Terakhir: Harapan Kita</h2>
                <p class="message">Aku harap kita bisa terus bersama, melewati apa pun. Mungkin suatu hari kita punya rumah kecil, anjing lucu, dan petualangan baru. Terima kasih karena sudah jadi bagian hidupku. Kamu bikin dunia ini lebih indah. Selamanya, milikmu. ❤️</p>
                <p class="message">Ini hadiah yang tak terlupakan, kan? 😊</p>
            </div>
        </div>
    </div>

    <script>
        let currentSection = 0;
        const sections = document.querySelectorAll('.section');

        function nextSection(index) {
            sections[currentSection].classList.remove('visible');
            currentSection = index;
            sections[currentSection].classList.add('visible');
            if (index === 4) {
                // Munculkan tombol rahasia setelah section 4
                setTimeout(() => document.getElementById('secretBtn').classList.remove('hidden'), 2000);
            }
        }

        // Scroll untuk membuka surprise
        window.addEventListener('scroll', () => {
            if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 100) {
                document.getElementById('surprise').classList.remove('hidden');
                document.getElementById('surprise').classList.add('visible');
            }
        });

        function showSurprise() {
            document.getElementById('surprise').classList.remove('hidden');
            document.getElementById('surprise').classList.add('visible');
        }
    </script>
</body>
</html>