<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PANDUAN REDISTRIBUSI SAHAM ENDFIELD</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #0d1117;
            --surface: #121821;
            --surface-soft: #1e293b;
            --text: #f8fafc;
            --muted: #94a3b8;
            --accent: #f97316;
            --accent-soft: rgba(249,115,22,.15);
            --border: rgba(255,255,255,.08);
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        html, body {
            min-height: 100%;
        }
        body {
            font-family: Inter, system-ui, sans-serif;
            background: radial-gradient(circle at top left, rgba(249,115,22,.08), transparent 18%),
                        radial-gradient(circle at bottom right, rgba(59,130,246,.08), transparent 20%),
                        var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        a {
            color: inherit;
            text-decoration: none;
        }
        .container {
            width: min(1120px, calc(100% - 40px));
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 0;
            border-bottom: 1px solid var(--border);
        }
        .header .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 1rem;
            font-weight: 700;
        }
        .header .brand-dot {
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: var(--accent);
            box-shadow: 0 0 20px rgba(249,115,22,.3);
        }
        nav {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
        }
        nav a {
            color: var(--muted);
            font-size: .95rem;
            transition: color .2s ease;
        }
        nav a:hover,
        nav a.active {
            color: var(--text);
        }
        .hero {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 36px;
            align-items: center;
            padding: 60px 0 72px;
        }
        .hero-copy {
            max-width: 620px;
        }
        .hero-copy .tagline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(249,115,22,.12);
            color: var(--accent);
            padding: 10px 16px;
            border-radius: 999px;
            font-size: .82rem;
            margin-bottom: 22px;
        }
        .hero-copy h1 {
            font-size: clamp(2.8rem, 4vw, 4.6rem);
            margin-bottom: 24px;
            line-height: 1.02;
        }
        .hero-copy p {
            color: var(--muted);
            font-size: 1.05rem;
            margin-bottom: 32px;
            max-width: 560px;
        }
        .hero-copy .cta {
            display: inline-flex;
            align-items: center;
            padding: 16px 28px;
            border-radius: 999px;
            background: var(--accent);
            color: #fff;
            font-weight: 600;
            transition: transform .2s ease, background .2s ease;
        }
        .hero-copy .cta:hover {
            transform: translateY(-2px);
            background: #fb923c;
        }
        .hero-image {
            border-radius: 28px;
            overflow: hidden;
            border: 1px solid var(--border);
            background: var(--surface);
        }
        .hero-image img {
            width: 100%;
            display: block;
            object-fit: cover;
            min-height: 420px;
        }
        .section {
            padding: 56px 0;
        }
        .section-title {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: .22em;
            font-size: .82rem;
            margin-bottom: 18px;
        }
        .section-title::before {
            content: '';
            display: inline-block;
            width: 34px;
            height: 1px;
            background: var(--accent);
        }
        .section h2 {
            font-size: clamp(2rem, 3vw, 3rem);
            margin-bottom: 30px;
            max-width: 760px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 28px;
        }
        .card h3 {
            margin-bottom: 14px;
            font-size: 1.15rem;
        }
        .card p {
            color: var(--muted);
            font-size: .98rem;
            line-height: 1.7;
        }
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }
        .portfolio-item {
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            min-height: 260px;
            background: #0f1724;
        }
        .portfolio-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .3s ease;
        }
        .portfolio-item:hover img {
            transform: scale(1.05);
        }
        .portfolio-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 18px;
            background: linear-gradient(180deg, transparent, rgba(14,23,33,.94));
        }
        .portfolio-info h4 {
            margin-bottom: 8px;
            font-size: 1.05rem;
        }
        .portfolio-info span {
            color: var(--muted);
            font-size: .95rem;
        }
        .cta-block {
            padding: 52px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            text-align: center;
        }
        .cta-block h2 {
            margin-bottom: 18px;
            font-size: clamp(2rem, 3vw, 2.6rem);
        }
        .cta-block p {
            color: var(--muted);
            margin-bottom: 24px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        .cta-block .cta {
            padding: 16px 30px;
        }
        footer {
            padding: 28px 0 40px;
            border-top: 1px solid var(--border);
            color: var(--muted);
        }
        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .footer-content p,
        .footer-content a {
            color: var(--muted);
            font-size: .95rem;
        }
        @media (max-width: 980px) {
            .hero {
                grid-template-columns: 1fr;
            }
            .grid-3,
            .portfolio-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <a href="#" class="brand"><span class="brand-dot"></span>PANDUAN REDISTRIBUSI SAHAM ENDFIELD</a>
            <nav>
                <a href="#home" class="active">Beranda</a>
                <a href="#about">Tentang</a>
                <a href="#services">Layanan</a>
                <a href="#portfolio">Portofolio</a>
                <a href="#contact">Kontak</a>
            </nav>
        </header>

        <main>
            <section id="home" class="hero">
                <div class="hero-copy">
                    <span class="tagline">Buku Panduan</span>
                    <h1>Panduan lengkap redistribusi saham Endfield</h1>
                    <p>Terapkan strategi redistribusi saham yang transparan, terstruktur, dan selaras dengan kebutuhan perusahaan serta pemegang saham.</p>
                    <a href="#about" class="cta">Pelajari Lebih Lanjut</a>
                </div>
                <div class="hero-image">
                    <img src="{{ asset('images/tooplate-creative-01.jpg') }}" alt="Ilustrasi buku panduan saham">
                </div>
            </section>

            <section id="about" class="section">
                <div class="section-title">Tentang</div>
                <h2>Siapa yang membutuhkan panduan ini?</h2>
                <div class="grid-3">
                    <div class="card">
                        <h3>Manajemen Perusahaan</h3>
                        <p>Panduan ini menjelaskan mekanisme redistribusi saham agar perubahan kepemilikan terencana dan stabil.</p>
                    </div>
                    <div class="card">
                        <h3>Pemegang Saham</h3>
                        <p>Memberikan pemahaman mengenai hak, alokasi, dan dampak redistribusi terhadap struktur kepemilikan.</p>
                    </div>
                    <div class="card">
                        <h3>Investor Baru</h3>
                        <p>Memperlihatkan proses keterbukaan dan rasionalisasi pembagian saham dalam konteks Endfield.</p>
                    </div>
                </div>
            </section>

            <section id="services" class="section">
                <div class="section-title">Layanan</div>
                <h2>Fokus utama dalam panduan ini</h2>
                <div class="grid-3">
                    <div class="card">
                        <h3>Analisis Kepemilikan</h3>
                        <p>Evaluasi struktur saham saat ini dan rekomendasi redistribusi berdasarkan tujuan strategis.</p>
                    </div>
                    <div class="card">
                        <h3>Rencana Eksekusi</h3>
                        <p>Langkah implementasi yang disusun untuk menjaga kejelasan dan kesinambungan operasional.</p>
                    </div>
                    <div class="card">
                        <h3>Pelaporan Transparan</h3>
                        <p>Panduan ini mendukung komunikasi yang jelas kepada pemangku kepentingan dan regulator.</p>
                    </div>
                </div>
            </section>

            <section id="portfolio" class="section">
                <div class="section-title">Portofolio</div>
                <h2>Contoh visual dan ilustrasi yang disertakan</h2>
                <div class="portfolio-grid">
                    <article class="portfolio-item">
                        <img src="{{ asset('images/tooplate-creative-02.jpg') }}" alt="Ilustrasi strategi saham">
                        <div class="portfolio-info">
                            <h4>Struktur Saham</h4>
                            <span>Pencitraan struktur pemegang saham</span>
                        </div>
                    </article>
                    <article class="portfolio-item">
                        <img src="{{ asset('images/tooplate-creative-03.jpg') }}" alt="Rencana eksekusi">
                        <div class="portfolio-info">
                            <h4>Rencana Eksekusi</h4>
                            <span>Alur kerja dan jadwal implementasi</span>
                        </div>
                    </article>
                    <article class="portfolio-item">
                        <img src="{{ asset('images/tooplate-creative-21.jpg') }}" alt="Identitas Damar Aditya">
                        <div class="portfolio-info">
                            <h4>Damar Aditya</h4>
                            <span>Endministrator</span>
                        </div>
                    </article>
                </div>
            </section>

            <section class="cta-block">
                <h2>Siap memulai redistribusi saham Endfield?</h2>
                <p>Gunakan panduan ini sebagai dasar untuk membangun skenario redistribusi yang aman, akuntabel, dan dapat dipahami oleh semua pihak.</p>
                <a href="#contact" class="cta">Hubungi Tim Kami</a>
            </section>

            <section id="contact" class="section">
                <div class="section-title">Kontak</div>
                <h2>Ingin diskusi lebih lanjut?</h2>
                <div class="card" style="background: rgba(255,255,255,.03);">
                    <p>Jika Anda memerlukan penyesuaian panduan ini untuk Endfield, silakan hubungi tim kami untuk konsultasi dan dukungan implementasi.</p>
                    <p style="margin-top: 18px; color: var(--text);"><strong>Email:</strong> kontak@endfield.com</p>
                    <p style="color: var(--text);"><strong>Telepon:</strong> +62 812 3456 7890</p>
                </div>
            </section>
        </main>

        <footer class="footer">
            <div class="footer-content">
                <p>© 2026 PANDUAN REDISTRIBUSI SAHAM ENDFIELD</p>
                <a href="#home">Kembali ke atas</a>
            </div>
        </footer>
    </div>
</body>
</html>
