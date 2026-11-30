@extends('layouts.app')

@section('title', 'Laporan Koperasi - KoperasiKu')

@section('content')
@php
    $rupiah = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
    $periode = ($dari || $sampai)
        ? 'Periode: ' . ($dari ? \Carbon\Carbon::parse($dari)->format('d/m/Y') : 'awal') . ' s.d. ' . ($sampai ? \Carbon\Carbon::parse($sampai)->format('d/m/Y') : 'sekarang')
        : 'Periode: Semua data';
    $labelSimpanan = ['pokok' => 'Simpanan Pokok', 'wajib' => 'Simpanan Wajib', 'sukarela' => 'Simpanan Sukarela'];
    $labelPinjaman = ['pengajuan' => 'Pengajuan', 'disetujui' => 'Disetujui (Berjalan)', 'ditolak' => 'Ditolak', 'lunas' => 'Lunas'];
    $warnaPinjaman = ['pengajuan' => 'secondary', 'disetujui' => 'primary', 'ditolak' => 'danger', 'lunas' => 'success'];
@endphp

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Laporan Koperasi</h3>
            <p class="text-muted mb-0">Ringkasan simpanan, pinjaman, angsuran, dan sisa piutang anggota.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.index') }}" class="btn btn-light border fw-semibold">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
            </a>
            <button type="button" class="btn btn-primary fw-semibold shadow-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Filter Periode -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 no-print">
        <div class="card-body p-4">
            <form action="{{ route('laporan.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Dari Tanggal</label>
                        <input type="date" name="dari" class="form-control" value="{{ $dari }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sampai Tanggal</label>
                        <input type="date" name="sampai" class="form-control" value="{{ $sampai }}">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-funnel me-1"></i> Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>
            <small class="text-muted d-block mt-3">
                <i class="bi bi-info-circle me-1"></i>Filter tanggal hanya memengaruhi data simpanan, pinjaman, dan angsuran. Angka sisa piutang selalu dihitung dari kondisi terkini.
            </small>
        </div>
    </div>

    <!-- Header Khusus Cetak -->
    <div class="d-none d-print-block text-center mb-4">
        <h4 class="fw-bold mb-1">KoperasiKu</h4>
        <h5 class="mb-1">Laporan Koperasi</h5>
        <p class="mb-0">{{ $periode }} &middot; Dicetak {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <p class="text-muted small mb-3 no-print"><i class="bi bi-calendar3 me-1"></i>{{ $periode }}</p>

    <!-- Ringkasan -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="bg-primary-subtle text-primary p-2 rounded-3 me-2"><i class="bi bi-people-fill"></i></span>
                        <small class="text-muted fw-semibold text-uppercase">Anggota</small>
                    </div>
                    <h4 class="fw-bold mb-0">{{ number_format($totalAnggota, 0, ',', '.') }}</h4>
                    <small class="text-muted">{{ number_format($totalAnggotaAktif, 0, ',', '.') }} anggota aktif</small>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="bg-success-subtle text-success p-2 rounded-3 me-2"><i class="bi bi-wallet2"></i></span>
                        <small class="text-muted fw-semibold text-uppercase">Simpanan</small>
                    </div>
                    <h4 class="fw-bold mb-0">{{ $rupiah($totalSimpanan) }}</h4>
                    <small class="text-muted">Total simpanan masuk</small>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="bg-warning-subtle text-warning p-2 rounded-3 me-2"><i class="bi bi-cash-stack"></i></span>
                        <small class="text-muted fw-semibold text-uppercase">Pinjaman</small>
                    </div>
                    <h4 class="fw-bold mb-0">{{ $rupiah($totalPinjamanDisetujui) }}</h4>
                    <small class="text-muted">Pinjaman disetujui</small>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="bg-info-subtle text-info p-2 rounded-3 me-2"><i class="bi bi-receipt"></i></span>
                        <small class="text-muted fw-semibold text-uppercase">Angsuran</small>
                    </div>
                    <h4 class="fw-bold mb-0">{{ $rupiah($totalAngsuran) }}</h4>
                    <small class="text-muted">{{ number_format($jumlahTransaksiAngsuran, 0, ',', '.') }} transaksi</small>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="bg-danger-subtle text-danger p-2 rounded-3 me-2"><i class="bi bi-journal-text"></i></span>
                        <small class="text-muted fw-semibold text-uppercase">Sisa Piutang</small>
                    </div>
                    <h4 class="fw-bold mb-0">{{ $rupiah($sisaPiutang) }}</h4>
                    <small class="text-muted">Pinjaman berjalan</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Rekap Simpanan -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h6 class="fw-bold mb-0"><i class="bi bi-wallet2 text-success me-2"></i>Rekap Simpanan per Jenis</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenis</th>
                                    <th class="text-center">Transaksi</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($labelSimpanan as $jenis => $label)
                                    <tr>
                                        <td class="fw-semibold">{{ $label }}</td>
                                        <td class="text-center">{{ number_format($rekapSimpanan[$jenis]['jumlah_transaksi'], 0, ',', '.') }}</td>
                                        <td class="text-end fw-semibold text-success">{{ $rupiah($rekapSimpanan[$jenis]['total']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">Total Simpanan</th>
                                    <th class="text-end text-success">{{ $rupiah($totalSimpanan) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekap Pinjaman -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h6 class="fw-bold mb-0"><i class="bi bi-cash-coin text-warning me-2"></i>Rekap Pinjaman per Status</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Status</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($labelPinjaman as $status => $label)
                                    @php
                                        $nominal = in_array($status, ['disetujui', 'lunas'])
                                            ? $rekapPinjaman[$status]['total_disetujui']
                                            : $rekapPinjaman[$status]['total_pengajuan'];
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="badge bg-{{ $warnaPinjaman[$status] }}-subtle text-{{ $warnaPinjaman[$status] }} border border-{{ $warnaPinjaman[$status] }}-subtle px-3 py-1">
                                                {{ $label }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ number_format($rekapPinjaman[$status]['jumlah'], 0, ',', '.') }}</td>
                                        <td class="text-end fw-semibold">{{ $rupiah($nominal) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Angsuran -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center gap-2">
            <h6 class="fw-bold mb-0"><i class="bi bi-receipt text-primary me-2"></i>Riwayat Angsuran {{ ($dari || $sampai) ? 'pada Periode Ini' : 'Terbaru' }}</h6>
            <a href="{{ route('angsuran.index') }}" class="btn btn-sm btn-outline-primary no-print">Lihat Semua</a>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Anggota</th>
                            <th class="text-center">Angsuran Ke</th>
                            <th>Tanggal Bayar</th>
                            <th class="text-end">Jumlah Tagihan</th>
                            <th class="text-end">Jumlah Bayar</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($angsuranTerbaru as $angsuran)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $angsuran->pinjaman->anggota->nama ?? '-' }}</div>
                                    <small class="text-muted">NIK: {{ $angsuran->pinjaman->anggota->nik ?? '-' }}</small>
                                </td>
                                <td class="text-center"><span class="badge bg-secondary">Ke-{{ $angsuran->angsuran_ke }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($angsuran->tanggal_bayar)->format('d/m/Y') }}</td>
                                <td class="text-end">{{ $rupiah($angsuran->jumlah_tagihan) }}</td>
                                <td class="text-end fw-semibold text-success">{{ $rupiah($angsuran->jumlah_bayar) }}</td>
                                <td class="text-center">
                                    @if($angsuran->status === 'lunas')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">Lunas</span>
                                    @elseif($angsuran->status === 'sebagian')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1">Sebagian</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1">Tertunggak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data angsuran pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($angsuranTerbaru->isNotEmpty())
                <small class="text-muted d-block mt-3">Menampilkan maksimal 10 angsuran terbaru. Klik "Lihat Semua" untuk daftar lengkap.</small>
            @endif
        </div>
    </div>
</div>

<style>
    @media print {
        .app-sidebar,
        .app-topbar,
        .sidebar-backdrop,
        .no-print {
            display: none !important;
        }
        .app-main {
            margin-left: 0 !important;
        }
        .app-content {
            padding: 0 !important;
        }
        body {
            background: #fff !important;
        }
        .container {
            max-width: 100% !important;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
            break-inside: avoid;
        }
        .table {
            font-size: 0.8rem;
        }
    }
</style>
@endsection
