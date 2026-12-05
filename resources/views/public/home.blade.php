<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Kenali Deutsch Club SMKN 1 Garut, tempat belajar bahasa dan budaya Jerman bersama.">
    <title>Deutsch Club · SMKN 1 Garut</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dc-info dc-home">
    @include('public.partials.nav', ['active' => 'home'])

    <main>
        <header class="dc-hero-section">
            <div class="dc-hero-overlay" aria-hidden="true"></div>
            <div class="dc-container dc-hero-container">
                <p class="dc-hero-badge">Ekstrakurikuler · SMKN 1 Garut</p>
                <h1 class="dc-hero-title">Belajar bahasa.<br>Menjelajah <span>budaya.</span></h1>
                <p class="dc-hero-quote">Tempat bertemu, belajar, dan tumbuh bersama lewat bahasa Jerman.</p>
                <div class="dc-hero-actions">
                    <a href="{{ route('profile') }}" class="dc-btn-primary">Kenali Deutsch Club</a>
                    <a href="{{ route('info') }}" class="dc-btn-outline">Lihat anggota &amp; kegiatan</a>
                </div>
            </div>
        </header>

        <section class="dc-container dc-home-main" aria-labelledby="welcome-heading">
            <div class="dc-home-intro">
                <div>
                    <p class="dc-eyebrow">Hallo, willkommen!</p>
                    <h2 id="welcome-heading">Bahasa baru, pengalaman baru.</h2>
                </div>
                <p>Deutsch Club adalah ruang untuk mengenal bahasa dan budaya Jerman dengan cara yang menyenangkan—sambil berteman dan mencoba hal-hal baru.</p>
            </div>
            <div class="dc-home-points">
                <article class="dc-home-point">
                    <span aria-hidden="true">01</span>
                    <div><h3>Ngobrol dalam bahasa Jerman</h3><p>Mulai dari percakapan sederhana, belajar bareng tanpa takut salah.</p></div>
                </article>
                <article class="dc-home-point">
                    <span aria-hidden="true">02</span>
                    <div><h3>Mengenal budaya lebih dekat</h3><p>Dari film sampai kebiasaan sehari-hari, selalu ada hal baru untuk dibahas.</p></div>
                </article>
                <article class="dc-home-point">
                    <span aria-hidden="true">03</span>
                    <div><h3>Berani mencoba hal baru</h3><p>Ketemu teman baru, berbagi ide, dan tumbuh bersama sebagai satu klub.</p></div>
                </article>
            </div>

            <aside class="dc-meetup">
                <div>
                    <p class="dc-eyebrow">Jadwal latihan</p>
                    <h2>Kapan kita ketemu?</h2>
                </div>
                <p><strong>Selasa &amp; Kamis</strong><br>15.30–17.00 WIB · Ruang Bahasa SMKN 1 Garut</p>
            </aside>
            <div class="dc-home-more">
                <p>Penasaran dengan kegiatan kami?</p>
                <a href="{{ route('info') }}#kegiatan">Lihat cerita dan dokumentasinya <span aria-hidden="true">→</span></a>
            </div>
        </section>
    </main>

    @include('public.partials.footer')
</body>
</html>
