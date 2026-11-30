<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ]);

        $dari = $request->input('dari');
        $sampai = $request->input('sampai');

        $simpananQuery = Simpanan::query()
            ->when($dari, fn ($q) => $q->whereDate('tanggal_simpan', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal_simpan', '<=', $sampai));

        $angsuranQuery = Angsuran::query()
            ->when($dari, fn ($q) => $q->whereDate('tanggal_bayar', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal_bayar', '<=', $sampai));

        $pinjamanQuery = Pinjaman::query()
            ->when($dari, fn ($q) => $q->whereDate('created_at', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('created_at', '<=', $sampai));

        $totalSimpanan = (clone $simpananQuery)->sum('jumlah_simpanan');
        $totalAngsuran = (clone $angsuranQuery)->sum('jumlah_bayar');
        $jumlahTransaksiAngsuran = (clone $angsuranQuery)->count();
        $totalPinjamanDisetujui = (clone $pinjamanQuery)
            ->whereIn('status', ['disetujui', 'lunas'])
            ->sum('jumlah_disetujui');

        $rekapSimpanan = collect(['pokok', 'wajib', 'sukarela'])->mapWithKeys(function ($jenis) use ($simpananQuery) {
            $row = (clone $simpananQuery)
                ->where('jenis_simpanan', $jenis)
                ->selectRaw('COUNT(*) as jumlah_transaksi, COALESCE(SUM(jumlah_simpanan), 0) as total')
                ->first();

            return [$jenis => [
                'jumlah_transaksi' => (int) $row->jumlah_transaksi,
                'total' => (float) $row->total,
            ]];
        });

        $rekapPinjaman = collect(['pengajuan', 'disetujui', 'ditolak', 'lunas'])->mapWithKeys(function ($status) use ($pinjamanQuery) {
            $row = (clone $pinjamanQuery)
                ->where('status', $status)
                ->selectRaw('COUNT(*) as jumlah, COALESCE(SUM(jumlah_pengajuan), 0) as total_pengajuan, COALESCE(SUM(jumlah_disetujui), 0) as total_disetujui')
                ->first();

            return [$status => [
                'jumlah' => (int) $row->jumlah,
                'total_pengajuan' => (float) $row->total_pengajuan,
                'total_disetujui' => (float) $row->total_disetujui,
            ]];
        });

        $sisaPiutang = Pinjaman::where('status', 'disetujui')
            ->withSum('angsuran', 'jumlah_bayar')
            ->get()
            ->sum(function ($pinjaman) {
                $disetujui = (float) ($pinjaman->jumlah_disetujui ?? $pinjaman->jumlah_pengajuan);
                $dibayar = (float) ($pinjaman->angsuran_sum_jumlah_bayar ?? 0);

                return max(0, $disetujui - $dibayar);
            });

        $angsuranTerbaru = (clone $angsuranQuery)
            ->with('pinjaman.anggota')
            ->orderByDesc('tanggal_bayar')
            ->limit(10)
            ->get();

        return view('laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'totalAnggota' => Anggota::count(),
            'totalAnggotaAktif' => Anggota::where('status', 'aktif')->count(),
            'totalSimpanan' => $totalSimpanan,
            'totalPinjamanDisetujui' => $totalPinjamanDisetujui,
            'totalAngsuran' => $totalAngsuran,
            'jumlahTransaksiAngsuran' => $jumlahTransaksiAngsuran,
            'sisaPiutang' => $sisaPiutang,
            'rekapSimpanan' => $rekapSimpanan,
            'rekapPinjaman' => $rekapPinjaman,
            'angsuranTerbaru' => $angsuranTerbaru,
        ]);
    }
}
