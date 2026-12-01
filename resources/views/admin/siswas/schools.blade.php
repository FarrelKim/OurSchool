@extends('admin.layout')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin-bottom: 10px;">Data Siswa</h2>
    <p style="color: #64748b;">Pilih sekolah untuk mengelola data siswa</p>
</div>

@if ($sekolahs->isEmpty())
    <div style="background: white; border-radius: 15px; padding: 40px; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <p style="color: #64748b; font-size: 1rem;">Tidak ada data sekolah. Silakan tambahkan sekolah terlebih dahulu.</p>
    </div>
@else
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        @foreach ($sekolahs as $sekolah)
            <div style="background: white; border-radius: 15px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); transition: 0.3s; cursor: pointer;"
                 onmouseover="this.style.boxShadow='0 10px 15px -3px rgba(0,0,0,0.15)'" 
                 onmouseout="this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.1)'">
                
                <div style="margin-bottom: 15px;">
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin: 0 0 8px 0;">{{ $sekolah->nama }}</h3>
                    <p style="color: #64748b; font-size: 0.9rem; margin: 5px 0;">
                        <i class="fa-solid fa-graduation-cap" style="color: var(--navy); margin-right: 6px;"></i>
                        {{ $sekolah->jurusans()->count() }} Program
                    </p>
                    <p style="color: #64748b; font-size: 0.9rem; margin: 5px 0;">
                        <i class="fa-solid fa-users" style="color: var(--navy); margin-right: 6px;"></i>
                        @php
                            $totalSiswa = $sekolah->jurusans()->with('siswas')->get()->sum(function($j) { return $j->siswas->count(); });
                        @endphp
                        {{ $totalSiswa }} Siswa
                    </p>
                    @if ($sekolah->alamat)
                        <p style="color: #64748b; font-size: 0.85rem; margin: 5px 0;">
                            <i class="fa-solid fa-map-pin" style="color: var(--navy); margin-right: 6px;"></i>
                            {{ $sekolah->alamat }}
                        </p>
                    @endif
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px; padding-top: 15px; border-top: 1px solid #f1f5f9;">
                    <a href="{{ route('admin.siswas.show', $sekolah->id) }}" style="flex: 1; text-align: center; padding: 10px 15px; background: #f0f4f8; color: var(--navy); border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.2s;"
                       onmouseover="this.style.background='#e2e8f0'" 
                       onmouseout="this.style.background='#f0f4f8'">
                        <i class="fa-solid fa-eye" style="margin-right: 5px;"></i>Lihat Data
                    </a>
                    <a href="{{ route('admin.siswas.create', ['sekolah_id' => $sekolah->id]) }}" style="flex: 1; text-align: center; padding: 10px 15px; background: var(--navy); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.2s;"
                       onmouseover="this.style.background='#051e41'" 
                       onmouseout="this.style.background='var(--navy)'">
                        <i class="fa-solid fa-plus" style="margin-right: 5px;"></i>Tambah Siswa
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
