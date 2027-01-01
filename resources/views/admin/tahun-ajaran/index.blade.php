@extends('layouts.admin')

@section('title', 'Manajemen Tahun Ajaran')

@section('breadcrumb-parent', 'Data Master')
@section('breadcrumb-current', 'Tahun Ajaran')

@section('admin-content')
<div class="space-y-6 animate-fade-in-up">
    <div class="admin-heading">
        <div class="admin-heading-copy">
            <h1 class="admin-heading-title">Tahun Ajaran</h1>
            <p class="page-subtitle">Kelola semester dan tanggal berlakunya setiap periode akademik.</p>
        </div>
        <a href="{{ route('admin.tahun-ajaran.create') }}" class="btn-primary">
            <svg class="size-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M12 5v14m7-7H5" />
            </svg>
            Tambah Tahun Ajaran
        </a>
    </div>

    <section class="admin-period-summary" aria-labelledby="periode-aktif">
        <x-siakad-icon name="calendar" />
        <div>
            <h2 id="periode-aktif">Periode aktif</h2>
            @if($tahunAktif)
                <p class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <strong>{{ $tahunAktif->nama }}</strong>
                    <span>{{ $tahunAktif->semester_label }}</span>
                </p>
            @else
                <p>Belum ada tahun ajaran aktif.</p>
            @endif
        </div>
        @if($tahunAktif)
            <p class="admin-period-dates">
                <time datetime="{{ $tahunAktif->tanggal_mulai->toDateString() }}">{{ $tahunAktif->tanggal_mulai->locale('id')->isoFormat('D MMM YYYY') }}</time>
                <span aria-hidden="true">–</span>
                <time datetime="{{ $tahunAktif->tanggal_selesai->toDateString() }}">{{ $tahunAktif->tanggal_selesai->locale('id')->isoFormat('D MMM YYYY') }}</time>
            </p>
        @endif
    </section>

    <section class="card admin-period-list" aria-labelledby="daftar-periode">
        <div class="card-header">
            <div>
                <h2 id="daftar-periode">Daftar tahun ajaran</h2>
                <p>{{ $tahunAjarans->total() }} periode ditemukan</p>
            </div>
        </div>
        <form method="GET" action="{{ route('admin.tahun-ajaran.index') }}" class="admin-filter admin-period-filter">
            <div>
                <label for="filter-search" class="form-label">Cari tahun ajaran</label>
                <input type="search" id="filter-search" name="search" value="{{ request('search') }}" placeholder="Contoh 2026/2027" class="form-input" />
            </div>
            <div>
                <label for="filter-semester" class="form-label">Semester</label>
                <select name="semester" id="filter-semester" class="form-select">
                    <option value="">Semua</option>
                    <option value="1" @selected(request('semester') === '1')>Semester 1</option>
                    <option value="2" @selected(request('semester') === '2')>Semester 2</option>
                </select>
            </div>
            <div>
                <label for="filter-status" class="form-label">Status</label>
                <select name="status" id="filter-status" class="form-select">
                    <option value="">Semua</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <div class="admin-heading-actions">
                <button type="submit" class="btn-primary">Terapkan</button>
                @if(request()->filled('search') || request()->filled('semester') || request()->filled('status'))
                    <a href="{{ route('admin.tahun-ajaran.index') }}" class="btn-secondary">Atur Ulang</a>
                @endif
            </div>
        </form>

        <div class="admin-table-scroll">
            <table class="data-table admin-period-table" role="table" aria-labelledby="daftar-periode">
                <thead role="rowgroup">
                    <tr role="row">
                        <th role="columnheader" scope="col">Tahun Ajaran</th>
                        <th role="columnheader" scope="col">Semester</th>
                        <th role="columnheader" scope="col">Tanggal Mulai</th>
                        <th role="columnheader" scope="col">Tanggal Selesai</th>
                        <th role="columnheader" scope="col">Status</th>
                        <th role="columnheader" scope="col" class="admin-period-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @forelse($tahunAjarans as $ta)
                        <tr role="row">
                            <th scope="row" role="rowheader" data-label="Tahun Ajaran">{{ $ta->nama }}</th>
                            <td role="cell" data-label="Semester">
                                <span class="badge {{ $ta->semester == '1' ? 'badge-info' : 'badge-warning' }}">{{ $ta->semester_label }}</span>
                            </td>
                            <td role="cell" data-label="Tanggal Mulai" class="tabular-nums">{{ $ta->tanggal_mulai->locale('id')->isoFormat('D MMMM YYYY') }}</td>
                            <td role="cell" data-label="Tanggal Selesai" class="tabular-nums">{{ $ta->tanggal_selesai->locale('id')->isoFormat('D MMMM YYYY') }}</td>
                            <td role="cell" data-label="Status">
                                @if($ta->is_aktif)
                                    <span class="badge badge-status-aktif">Aktif</span>
                                @else
                                    <span class="badge badge-status-tidak-aktif">Nonaktif</span>
                                @endif
                            </td>
                            <td role="cell" class="admin-period-actions whitespace-nowrap">
                                <span class="inline-flex items-center gap-2">
                                    @if(!$ta->is_aktif)
                                        <form action="{{ route('admin.tahun-ajaran.set-aktif', $ta) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="Aktifkan" aria-label="Aktifkan {{ $ta->nama_lengkap }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)] hover:bg-emerald-100">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.tahun-ajaran.edit', $ta) }}" title="Edit" aria-label="Edit {{ $ta->nama_lengkap }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gold-100 text-gold-700 ring-1 ring-gold-200 transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)] hover:bg-gold-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                        </svg>
                                    </a>
                                    @if(!$ta->is_aktif)
                                        <form action="{{ route('admin.tahun-ajaran.destroy', $ta) }}" method="POST" class="inline" data-confirm="Apakah Anda yakin ingin menghapus tahun ajaran {{ $ta->nama_lengkap }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus" aria-label="Hapus {{ $ta->nama_lengkap }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-rose-50 text-rose-700 ring-1 ring-rose-100 transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)] hover:bg-rose-100">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr role="row"><td role="cell" colspan="6" class="text-center py-10"><p class="font-bold text-navy-900">Belum ada data yang cocok.</p><p class="text-sm text-slate-500 mt-1">Ubah kata kunci atau atur ulang filter.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tahunAjarans->hasPages())
            <div class="pagination-wrapper">
                {{ $tahunAjarans->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
