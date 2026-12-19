@extends('layouts.app')

@section('title', 'Pelunasan Piutang')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Daftar Piutang Karyawan</h2>
            <p class="text-muted">Kelola pelunasan piutang dan pantau riwayat pelunasan</p>
        </div>
        @php
            $totalBelumLunas = $karyawans->sum('total_piutang');
            $totalKaryawanBelumLunas = $karyawans->where('total_piutang', '>', 0)->count();
        @endphp
        @if($totalBelumLunas > 0)
            <button type="button" class="btn btn-danger shadow-sm fw-bold px-4"
                data-bs-toggle="modal" data-bs-target="#modalLunasiSemua">
                <i class="bi bi-check2-all me-1"></i> Lunasi Semua Karyawan
            </button>
        @endif
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Modal Konfirmasi Lunasi Semua --}}
    @if($totalBelumLunas > 0)
    <div class="modal fade" id="modalLunasiSemua" tabindex="-1" aria-labelledby="modalLunasiSemuaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold" id="modalLunasiSemuaLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Pelunasan Massal
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="alert alert-warning border-0 d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-shield-exclamation fs-4"></i>
                        <div>Tindakan ini <strong>tidak dapat dibatalkan</strong>. Semua piutang aktif akan ditandai lunas.</div>
                    </div>
                    <ul class="list-group list-group-flush mb-1">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Karyawan Belum Lunas</span>
                            <span class="fw-bold text-danger">{{ $totalKaryawanBelumLunas }} karyawan</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Total Piutang yang Akan Dilunasi</span>
                            <span class="fw-bold text-danger fs-5">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</span>
                        </li>
                    </ul>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i> Batal
                    </button>
                    <form action="{{ route('piutang.bayar-semua-karyawan') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger fw-bold px-4">
                            <i class="bi bi-check2-all me-1"></i> Ya, Lunasi Semua
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="mb-3">
                <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari nama karyawan...">
            </div>
            <div class="table-responsive">
                <table class="table table-hover searchable-table align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th data-orderable="false" style="width: 50px;">No</th>
                            <th>Nama Karyawan</th>
                            <th>Departemen</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Sisa Piutang</th>
                            <th class="text-center" data-orderable="false" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($karyawans as $index => $karyawan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold">{{ $karyawan->nama_karyawan }}</div>
                                    <small class="text-muted">NIP: {{ $karyawan->nip }}</small>
                                </td>
                                <td>{{ $karyawan->departemen->nama_departemen ?? '-' }}</td>
                                <td class="text-center">
                                    @if($karyawan->total_piutang > 0)
                                        <span class="badge bg-danger">Belum Lunas</span>
                                    @else
                                        <span class="badge bg-success"><i class="bi bi-check-lg"></i> Lunas</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold {{ $karyawan->total_piutang > 0 ? 'text-danger' : 'text-muted' }}">
                                    Rp {{ number_format($karyawan->total_piutang, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('piutang.show', $karyawan) }}"
                                        class="btn btn-primary btn-sm px-3 shadow-sm">
                                        <i class="bi bi-eye"></i>
                                        {{ $karyawan->total_piutang > 0 ? 'Detail & Lunasi' : 'Lihat Riwayat' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-info-circle fs-2 d-block mb-2 text-primary"></i>
                                    Belum ada karyawan yang tercatat memiliki piutang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection