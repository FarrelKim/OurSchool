@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #2563eb;
        --primary-soft: #eff6ff;
        --bg-body: #f8fafc;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --white: #ffffff;
        --border-color: #e2e8f0;
    }

    * { 
        margin: 0; padding: 0; box-sizing: border-box; 
        font-family: 'Inter', sans-serif;
    }
    
    body { 
        background-color: var(--bg-body); 
        color: var(--text-dark);
        min-height: 100vh;
    }
    
    .layout-wrapper {
        display: flex;
        width: 100%;
    }

    main { 
        flex: 1;
        margin-left: 160px;
        min-height: 100vh;
        transition: all 0.3s ease;
    }
    
    .main-container { 
        width: 100%;
        max-width: 1200px; 
        margin: 0;        
        padding: 40px;    
    }
    
    .page-header {
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        margin-bottom: 35px;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .page-header h1 { font-size: 1.75rem; font-weight: 700; color: var(--text-dark); letter-spacing: -0.02em; }
    
    .btn-add {
        background: var(--primary); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; 
        transition: 0.2s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem; cursor: pointer;
    }
    .btn-add:hover { background: #1d4ed8; transform: translateY(-1px); }

    .table-container {
        background: var(--white); 
        border: 1px solid var(--border-color);
        border-radius: 12px; 
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: var(--primary-soft);
        padding: 16px;
        text-align: left;
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--primary);
        border-bottom: 2px solid var(--border-color);
    }

    td {
        padding: 16px;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.9rem;
    }

    tr:hover {
        background: #f9fafb;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .badge-admin {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .badge-super-admin {
        background: #fce7f3;
        color: #831843;
        border: 1px solid #fbcfe8;
    }

    .action-btns {
        display: flex;
        gap: 8px;
    }

    .btn-icon {
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        border: 1px solid var(--border-color);
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-edit {
        color: var(--primary);
        border-color: #bfdbfe;
        background: #eff6ff;
    }
    .btn-edit:hover {
        background: #dbeafe;
    }

    .btn-delete {
        color: #dc2626;
        border-color: #fecaca;
        background: #fee2e2;
    }
    .btn-delete:hover {
        background: #fecaca;
    }

    .alert {
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 24px;
        border-left: 4px solid;
    }

    .alert-success {
        background: #ecfdf5;
        color: #065f46;
        border-left-color: #10b981;
    }

    .alert-error {
        background: #fef2f2;
        color: #991b1b;
        border-left-color: #ef4444;
    }

    @media (max-width: 1024px) {
        main { margin-left: 0; }
        .main-container { padding: 20px; }
    }
</style>

<div class="layout-wrapper">
    @include('admin/partials/sidebar')

    <main>
        <div class="main-container">
            <div class="page-header">
                <div>
                    <h1>Manajemen User</h1>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola pengguna sistem admin</p>
                </div>
                <a href="{{ route('admin.users.create') }}" class="btn-add">
                    <i class="fa-solid fa-plus"></i> Tambah User
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <strong>{{ $user->name }}</strong>
                                    @if($user->id === auth()->id())
                                        <span style="font-size: 0.8rem; color: var(--text-muted);"> (You)</span>
                                    @endif
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->role === 'super_admin')
                                        <span class="badge badge-super-admin">Super Admin</span>
                                    @else
                                        <span class="badge badge-admin">Admin</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.85rem; color: var(--text-muted);">
                                    {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn-icon btn-edit">
                                            <i class="fa-solid fa-pencil fa-sm"></i> Edit
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus user ini?')">
                                                    <i class="fa-solid fa-trash-can fa-sm"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    <i class="fa-solid fa-users" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                    Belum ada user
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

@endsection
