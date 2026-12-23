<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI-INFO PST BPS Tolitoli</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #0f172a;
            color: #ffffff;
            font-family: 'Segoe UI', system-ui, sans-serif;
            overflow: hidden;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        #stage {
            position: relative;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        #bg-blur {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            filter: blur(28px) brightness(0.45);
            transform: scale(1.1);
            z-index: 0;
        }
        #media-img, #media-video {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: none;
        }
        #empty-state {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 2rem;
        }
        #empty-state h1 { font-size: 3rem; margin-bottom: 1rem; color: #f8fafc; }
        #empty-state p { font-size: 1.5rem; color: #cbd5e1; }
        #footer {
            height: 68px;
            background: #020617;
            border-top: 3px solid #f97316;
            display: flex;
            align-items: center;
            z-index: 10;
        }
        #clock {
            min-width: 190px;
            padding: 0 20px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            background: #f97316;
            color: #fff;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #marquee-wrap {
            flex: 1;
            overflow: hidden;
            white-space: nowrap;
            padding: 0 20px;
        }
        #running-text {
            display: inline-block;
            font-size: 1.65rem;
            font-weight: 500;
            padding-left: 100%;
            animation: scroll 22s linear infinite;
        }
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
    </style>
</head>
<body>
    <div id="stage">
        <div id="bg-blur"></div>
        <img id="media-img" alt="Slide PST">
        <video id="media-video" muted playsinline></video>
        <div id="empty-state">
            <h1>BPS Kabupaten Tolitoli</h1>
            <p>Selamat datang di Pelayanan Statistik Terpadu (PST). Belum ada informasi slide aktif saat ini.</p>
        </div>
    </div>

    <div id="footer">
        <div id="clock">--:--:-- WITA</div>
        <div id="marquee-wrap">
            <span id="running-text">Memuat informasi...</span>
        </div>
    </div>

    <script>
        let slides = [];
        let currentIndex = 0;
        let slideTimer = null;

        const imgEl = document.getElementById('media-img');
        const vidEl = document.getElementById('media-video');
        const bgBlur = document.getElementById('bg-blur');
        const emptyEl = document.getElementById('empty-state');
        const runningTextEl = document.getElementById('running-text');
        const clockEl = document.getElementById('clock');

        function updateClock() {
            const now = new Date();
            const waktu = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Makassar',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            }).format(now).replace(/\./g, ':');
            clockEl.textContent = `${waktu} WITA`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        function showEmpty() {
            imgEl.style.display = 'none';
            vidEl.style.display = 'none';
            vidEl.pause();
            bgBlur.style.backgroundImage = 'none';
            emptyEl.style.display = 'block';
        }

        function playNextSlide() {
            clearTimeout(slideTimer);
            if (!slides.length) {
                showEmpty();
                return;
            }

            if (currentIndex >= slides.length) currentIndex = 0;
            const slide = slides[currentIndex];
            emptyEl.style.display = 'none';

            if (slide.tipe === 'image') {
                vidEl.style.display = 'none';
                vidEl.pause();
                imgEl.src = slide.url;
                imgEl.style.display = 'block';
                bgBlur.style.backgroundImage = `url('${slide.url}')`;

                slideTimer = setTimeout(() => {
                    currentIndex = (currentIndex + 1) % slides.length;
                    playNextSlide();
                }, (slide.durasi_detik || 10) * 1000);
            } else {
                imgEl.style.display = 'none';
                bgBlur.style.backgroundImage = 'none';
                vidEl.src = slide.url;
                vidEl.style.display = 'block';
                vidEl.currentTime = 0;
                vidEl.play().catch(() => {});

                vidEl.onended = () => {
                    currentIndex = (currentIndex + 1) % slides.length;
                    playNextSlide();
                };
            }
        }

        async function fetchSlides() {
            try {
                const res = await fetch('/display/slides', { cache: 'no-store' });
                if (!res.ok) return;
                const data = await res.json();
                const changed = JSON.stringify(data) !== JSON.stringify(slides);
                if (changed) {
                    slides = data;
                    if (currentIndex >= slides.length) currentIndex = 0;
                    playNextSlide();
                }
            } catch (e) {
                // Server mati: pertahankan data terakhir di layar
                console.warn('Gagal sinkron slide, mempertahankan tampilan terakhir.');
            }
        }

        async function fetchState() {
            try {
                const res = await fetch('/display/state', { cache: 'no-store' });
                if (!res.ok) return;
                const data = await res.json();
                if (data.running_text && runningTextEl.textContent !== data.running_text) {
                    runningTextEl.textContent = data.running_text;
                }
            } catch (e) {
                // Server mati: pertahankan running text terakhir
                console.warn('Gagal sinkron state.');
            }
        }

        fetchSlides();
        fetchState();
        setInterval(fetchSlides, 45000); // Sinkron ulang slide tiap 45 detik
        setInterval(fetchState, 10000);  // Sinkron running text tiap 10 detik
    </script>
</body>
</html>