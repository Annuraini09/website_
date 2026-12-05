<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Profil Deutsch Club SMKN 1 Garut, ekstrakurikuler bahasa dan budaya Jerman.">
    <title>Profil Ekskul · Deutsch Club</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dc-info dc-profile-page">
    @include('public.partials.nav', ['active' => 'profile'])

    <header class="dc-info-hero">
        <div class="dc-container">
            <p class="dc-eyebrow">Deutsch Club · SMKN 1 Garut</p>
            <h1>Ruang untuk belajar dan berkembang</h1>
            <p>Wadah pengembangan potensi, bahasa, dan budaya Jerman.</p>
        </div>
    </header>

    <main class="dc-container dc-profile-main">
        <section class="dc-profile-overview" aria-label="Tentang Deutsch Club">
            <article class="dc-about-card">
                <p class="dc-eyebrow">Tentang kami</p>
                <h2 class="dc-section-title">Hallo! Kami Deutsch Club.</h2>
                <p>Deutsch Club SMKN 1 Garut adalah wadah bagi siswa-siswi yang tertarik pada bahasa, budaya, serta kesempatan studi dan karier yang berhubungan dengan Jerman. Kami belajar percakapan dasar <em>Sprechabend</em>, menonton film, dan mengenal kebudayaan.</p>
                <ul class="dc-info-list">
                    <li><strong>Berdiri sejak</strong><span>2021</span></li>
                    <li><strong>Jadwal latihan</strong><span>Selasa &amp; Kamis, 15.30–17.00 WIB</span></li>
                    <li><strong>Lokasi</strong><span>Ruang Bahasa SMKN 1 Garut</span></li>
                </ul>
            </article>

            <article class="dc-mentor-card">
                <img src="{{ asset('images/foto-pembinadc.jpeg') }}" alt="Pembina Deutsch Club, Alfia Tawaffiani Muslima" class="foto-pembina">
                <p class="dc-eyebrow">Pembina ekstrakurikuler</p>
                <h2>Alfia Tawaffiani Muslima</h2>
                <p class="dc-mentor-credential">Guru Bahasa Jerman · S.Pd., M.Hum.</p>
            </article>
        </section>

        <section class="dc-profile-values" aria-label="Visi dan misi">
            <article class="dc-vision-card">
                <span class="dc-vision-icon" aria-hidden="true">◎</span>
                <h2 class="dc-section-title">Visi</h2>
                <p>Menjadikan anggota Deutsch Club SMKN 1 Garut yang unggul, aktif, berwawasan global, serta siap bersaing di kancah internasional melalui penguasaan bahasa Jerman.</p>
            </article>
            <article class="dc-mission-card">
                <span class="dc-vision-icon" aria-hidden="true">✳</span>
                <h2 class="dc-section-title">Misi</h2>
                <ul>
                    <li>Mengadakan kegiatan belajar bahasa Jerman yang interaktif dan menyenangkan.</li>
                    <li>Memperkenalkan budaya Jerman secara kreatif.</li>
                    <li>Membangun relasi dan rasa percaya diri antaranggota.</li>
                </ul>
            </article>
        </section>

        <div class="dc-profile-cta">
            <p>Belajar paling seru kalau dilakukan bersama.</p>
            <a href="{{ route('info') }}">Kenali anggota dan kegiatan kami <span aria-hidden="true">→</span></a>
        </div>
    </main>

    @include('public.partials.footer')
</body>
</html>
