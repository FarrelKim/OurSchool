<style>
    /* Sidebar Updated to Light Theme */
    .sidebar {
        width: 280px; 
        height: 100vh; 
        background: #ffffff; /* Latar belakang putih */
        border-right: 1px solid #e2e8f0; 
        position: fixed; 
        left: 0; 
        top: 0;
        padding: 0; 
        overflow-y: auto; 
        z-index: 999;
        display: flex;
        flex-direction: column;
    }
    
    .sidebar-brand {
        padding: 30px 25px; 
        font-size: 1.25rem; 
        font-weight: 700;
        color: #1e293b; 
        display: flex; 
        align-items: center; 
        gap: 12px; 
        text-decoration: none;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 20px;
    }
    
    .sidebar-brand b { color: #3b82f6; } /* Warna biru sesuai logo */
    
    .sidebar-menu { list-style: none; padding: 0 15px; flex-grow: 1; }
    
    .sidebar-item { margin-bottom: 4px; }
    
    .sidebar-link {
        display: flex; 
        align-items: center; 
        gap: 12px; 
        padding: 12px 15px;
        color: #64748b; 
        text-decoration: none; 
        transition: 0.2s;
        font-weight: 500; 
        font-size: 0.9rem;
        border-radius: 8px;
    }
    
    .sidebar-link i {
        color: #94a3b8;
        transition: 0.2s;
    }
    
    .sidebar-link:hover { 
        background: #f8fafc; 
        color: #3b82f6; 
    }
    
    .sidebar-link:hover i {
        color: #3b82f6;
    }
    
    .sidebar-link.active { 
        background: #eff6ff; 
        color: #2563eb; 
    }
    
    .sidebar-link.active i {
        color: #2563eb;
    }
    
    .sidebar-divider { 
        height: 1px; 
        background: #f1f5f9; 
        margin: 15px 25px; 
    }
    
    .sidebar-user { 
        padding: 20px 25px; 
        border-top: 1px solid #f1f5f9; 
        background: #fcfcfd;
    }
    
    .sidebar-user-name { 
        display: block; 
        font-weight: 600; 
        margin-bottom: 12px; 
        color: #1e293b;
        font-size: 0.85rem;
    }
    
    .sidebar-logout { 
        width: 100%; 
        text-align: center; 
        background: transparent; 
        color: #ef4444; 
        border: 1px solid #fee2e2;
        padding: 8px 15px; 
        border-radius: 8px; 
        font-weight: 600; 
        font-size: 0.8rem; 
        cursor: pointer; 
        transition: 0.3s; 
    }
    
    .sidebar-logout:hover { 
        background: #ef4444; 
        color: white; 
        border-color: #ef4444;
    }
</style>

<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <img src="https://img.icons8.com/ios-filled/100/3b82f6/graduation-cap.png" width="35">
        <span>OUR<b>SCHOOL</b></span>
    </a>
    
    <ul class="sidebar-menu">
        <li class="sidebar-item">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge" style="width: 20px;"></i> Dashboard
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('admin.sekolahs.index') }}" class="sidebar-link {{ request()->is('admin/sekolah*') ? 'active' : '' }}">
                <i class="fa-solid fa-school" style="width: 20px;"></i> Data Sekolah
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('admin.siswas.index') }}" class="sidebar-link {{ request()->is('admin/siswa*') ? 'active' : '' }}">
                <i class="fa-solid fa-users" style="width: 20px;"></i> Data Siswa
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('admin.gurus.index') }}" class="sidebar-link {{ request()->is('admin/guru*') ? 'active' : '' }}">
                <i class="fa-solid fa-chalkboard-user" style="width: 20px;"></i> Data Guru
            </a>
        </li>
        @if(auth()->check() && auth()->user()->role === 'super_admin')
            <li class="sidebar-item">
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-tie" style="width: 20px;"></i> Manajemen User
                </a>
            </li>
        @endif
    </ul>
    
    <div class="sidebar-divider"></div>
    
    <ul class="sidebar-menu">
        <li class="sidebar-item">
            <a href="/" class="sidebar-link" target="_blank">
                <i class="fa-solid fa-eye" style="width: 20px;"></i> Lihat Web
            </a>
        </li>
    </ul>
    
    <div class="sidebar-user">
        <span class="sidebar-user-name">
            <i class="fa-regular fa-circle-user" style="margin-right: 5px; color: #94a3b8;"></i> 
            {{ Auth::user()->name ?? 'Administrator' }}
        </span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>
</aside>