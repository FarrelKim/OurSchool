@extends('admin.layout')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <a href="{{ route('admin.siswas.index') }}" style="color: #3b82f6; text-decoration: none; font-weight: 600; margin-bottom: 10px; display: inline-block;">
            <i class="fa-solid fa-arrow-left" style="margin-right: 5px;"></i>Kembali ke Daftar Sekolah
        </a>
        <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin-bottom: 5px;">Data Siswa</h2>
        <p style="color: #64748b;">{{ $sekolah->nama }}</p>
    </div>
    <a href="{{ route('admin.siswas.create', ['sekolah_id' => $sekolah->id]) }}" style="background: var(--navy); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.2s;"
       onmouseover="this.style.background='#051e41'" 
       onmouseout="this.style.background='var(--navy)'">
        <i class="fa-solid fa-plus" style="margin-right: 5px;"></i>Tambah Siswa
    </a>
</div>

@if (session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #22c55e;">
        <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i>{{ session('success') }}
    </div>
@endif

@if ($siswas->isEmpty())
    <div style="background: white; border-radius: 15px; padding: 40px; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <i class="fa-solid fa-inbox" style="font-size: 2.5rem; color: #cbd5e1; margin-bottom: 15px; display: block;"></i>
        <p style="color: #64748b; font-size: 1rem;">Belum ada data siswa</p>
        <a href="{{ route('admin.siswas.create', ['sekolah_id' => $sekolah->id]) }}" style="display: inline-block; background: var(--navy); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; margin-top: 15px; transition: 0.2s;"
           onmouseover="this.style.background='#051e41'" 
           onmouseout="this.style.background='var(--navy)'">
            <i class="fa-solid fa-plus" style="margin-right: 5px;"></i>Tambah Siswa
        </a>
    </div>
@else
    <div style="background: white; border-radius: 15px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #f1f5f9;">
                        <th style="text-align: left; padding: 12px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">NISN</th>
                        <th style="text-align: left; padding: 12px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Nama</th>
                        <th style="text-align: left; padding: 12px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Jenis Kelamin</th>
                        <th style="text-align: left; padding: 12px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Program</th>
                        <th style="text-align: left; padding: 12px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Tanggal Lahir</th>
                        <th style="text-align: left; padding: 12px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">No. Telp</th>
                        <th style="text-align: center; padding: 12px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswas as $siswa)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 15px 12px; color: var(--text-main); font-size: 0.95rem;">
                                <span style="background: #f0f4f8; padding: 4px 10px; border-radius: 6px; font-weight: 600;">{{ $siswa->nisn ?? '-' }}</span>
                            </td>
                            <td style="padding: 15px 12px; color: var(--text-main); font-size: 0.95rem;">{{ $siswa->nama }}</td>
                            <td style="padding: 15px 12px; color: var(--text-main); font-size: 0.95rem;">
                                @if ($siswa->jenis_kelamin === 'Laki-laki')
                                    <span style="background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem;">👨 Laki-laki</span>
                                @else
                                    <span style="background: #fce7f3; color: #831843; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem;">👩 Perempuan</span>
                                @endif
                            </td>
                            <td style="padding: 15px 12px; color: var(--text-main); font-size: 0.95rem;">{{ $siswa->jurusan->jurusan ?? '-' }}</td>
                            <td style="padding: 15px 12px; color: var(--text-main); font-size: 0.95rem;">
                                @if ($siswa->tanggal_lahir)
                                    {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td style="padding: 15px 12px; color: var(--text-main); font-size: 0.95rem;">{{ $siswa->no_telp ?? '-' }}</td>
                            <td style="padding: 15px 12px; text-align: center;">
                                <a href="{{ route('admin.siswas.edit', $siswa->id) }}" style="background: #e2e8f0; color: #475569; padding: 8px 12px; border-radius: 6px; text-decoration: none; font-weight: 600; transition: 0.2s; display: inline-block; margin-right: 5px;"
                                   onmouseover="this.style.background='#cbd5e1'" 
                                   onmouseout="this.style.background='#e2e8f0'">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.siswas.destroy', $siswa->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #fee2e2; color: #991b1b; padding: 8px 12px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; transition: 0.2s;"
                                            onmouseover="this.style.background='#fecaca'" 
                                            onmouseout="this.style.background='#fee2e2'">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
