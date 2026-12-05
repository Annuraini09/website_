<nav class="dc-navbar">
    <div class="dc-container dc-nav-inner">
        <a class="dc-brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-dc.jpg') }}" alt="Logo Deutsch Club">
            <span><strong>Deutsch Club</strong><small>Lernen · Freundschaft · Kultur</small></span>
        </a>
        <button class="dc-menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Buka menu navigasi">
            <span class="dc-menu-icon" aria-hidden="true"><i></i><i></i><i></i></span>
        </button>
        <nav class="dc-nav-links" id="primary-navigation" aria-label="Navigasi utama">
            <a class="{{ $active === 'home' ? 'active' : '' }}" href="{{ route('home') }}" @if($active === 'home') aria-current="page" @endif>Beranda</a>
            <a class="{{ $active === 'profile' ? 'active' : '' }}" href="{{ route('profile') }}" @if($active === 'profile') aria-current="page" @endif>Profil Ekskul</a>
            <a class="{{ $active === 'info' ? 'active' : '' }}" href="{{ route('info') }}" @if($active === 'info') aria-current="page" @endif>Anggota &amp; Kegiatan</a>
            <a class="dc-nav-admin" href="{{ route('login') }}">Login Admin</a>
        </nav>
    </div>
</nav>
