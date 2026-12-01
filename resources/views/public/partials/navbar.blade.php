
<header>
    <a href="{{ route('public.dashboard') }}" class="logo-link">
        <div class="logo">
            <img src="https://img.icons8.com/ios-filled/100/3b82f6/graduation-cap.png" width="35">
            <span>OUR<b>SCHOOL</b></span>
        </div>
    </a>
    <nav>
        <a href="{{ route('public.dashboard') }}" class="@if(request()->is('/') || request()->is('dashboard')) active @endif">Beranda</a>
        <a href="{{ route('public.sekolah') }}" class="@if(request()->is('sekolah*')) active @endif">Daftar Sekolah</a>
        <a href="{{ route('public.map') }}" class="@if(request()->is('peta')) active @endif">Peta</a>
        <a href="{{ route('public.informasi') }}" class="@if(request()->is('informasi')) active @endif">Informasi Kontak</a>
    </nav>
    <a href="/admin/dashboard"><button class="btn-top">Panel Admin</button></a>
</header>
