@extends('layouts.app')

@section('title', 'Reminder WhatsApp - KoperasiKu')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 fw-bold"><i class="bi bi-whatsapp text-success me-2"></i>Reminder WhatsApp</h1>
            <p class="text-muted mb-0">Kirim pengingat kepada anggota yang cicilan pinjamannya menunggak.</p>
        </div>
        <a href="{{ route('angsuran.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Data Angsuran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-start" role="alert">
        <i class="bi bi-whatsapp fs-4 me-3"></i>
        <div>
            <strong>Pengingat via WhatsApp.</strong>
            @if($gatewayConfigured)
                Klik <em>Kirim Otomatis</em> untuk mengirim pesan pengingat langsung melalui gateway WhatsApp (Fonnte).
                Tombol <em>Buka WhatsApp</em> tetap tersedia sebagai cadangan untuk mengirim manual.
            @else
                Token gateway WhatsApp belum diatur. Isi <code>FONNTE_TOKEN</code> pada file <code>.env</code>,
                atau gunakan tombol <em>Buka WhatsApp</em> untuk mengirim pesan secara manual.
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-danger-subtle text-danger p-3 rounded-3 me-3">
                        <i class="bi bi-receipt-cutoff fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold text-uppercase">Angsuran Menunggak</small>
                        <h3 class="fw-bold mb-0">{{ $summary['jumlah_transaksi'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning-subtle text-warning p-3 rounded-3 me-3">
                        <i class="bi bi-cash-stack fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold text-uppercase">Total Tunggakan</small>
                        <h3 class="fw-bold mb-0">Rp {{ number_format($summary['total_tunggakan'], 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary p-3 rounded-3 me-3">
                        <i class="bi bi-cash-coin fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted fw-semibold text-uppercase">Pinjaman Menunggak</small>
                        <h3 class="fw-bold mb-0">{{ $summary['jumlah_pinjaman'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('whatsapp.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Cari nama anggota, NIK, atau nomor telepon..." value="{{ $keyword ?? '' }}">
                    <button class="btn btn-primary px-4" type="submit">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Anggota</th>
                            <th>No. WhatsApp</th>
                            <th>Angsuran</th>
                            <th>Jatuh Tempo</th>
                            <th>Sisa Tagihan</th>
                            <th>Terakhir Diingatkan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($angsurans as $item)
                            @php
                                $anggota = $item->pinjaman->anggota ?? null;
                                $jatuhTempo = \Carbon\Carbon::parse($item->jatuh_tempo)->startOfDay();
                                $hariTerlambat = (int) $jatuhTempo->diffInDays(now()->startOfDay());
                                $sisa = max(0, (float) $item->jumlah_tagihan - (float) $item->jumlah_bayar);
                                $punyaNomor = filled(preg_replace('/\D+/', '', (string) ($anggota->no_telepon ?? '')));
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $anggota->nama ?? '-' }}</div>
                                    <small class="text-muted">NIK: {{ $anggota->nik ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($punyaNomor)
                                        {{ $anggota->no_telepon }}
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Belum ada</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">Ke-{{ $item->angsuran_ke }}</span>
                                    <small class="text-muted d-block">Pinjaman #{{ $item->pinjaman_id }}</small>
                                </td>
                                <td>
                                    {{ $jatuhTempo->format('d/m/Y') }}
                                    <small class="text-danger d-block">{{ $hariTerlambat }} hari terlambat</small>
                                </td>
                                <td class="fw-semibold text-danger">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->wa_reminder_sent_at)
                                        {{ \Carbon\Carbon::parse($item->wa_reminder_sent_at)->format('d/m/Y H:i') }}
                                    @else
                                        <span class="text-muted">Belum pernah</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($punyaNomor)
                                        @if($gatewayConfigured)
                                            <form action="{{ route('whatsapp.reminder', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Kirim pengingat WhatsApp otomatis ke anggota ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Kirim pesan pengingat otomatis via WhatsApp">
                                                    <i class="bi bi-send me-1"></i> Kirim Otomatis
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('whatsapp.chat', $item) }}" class="btn btn-sm btn-outline-success" title="Buka WhatsApp dengan pesan pengingat">
                                            <i class="bi bi-whatsapp me-1"></i> Buka WhatsApp
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Nomor WhatsApp belum tersedia">
                                            <i class="bi bi-whatsapp me-1"></i> Tidak Ada Nomor
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-emoji-smile fs-3 d-block mb-2 text-success"></i>
                                    Tidak ada cicilan yang menunggak. Semua pembayaran lancar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $angsurans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
