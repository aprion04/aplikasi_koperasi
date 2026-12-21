<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function __construct(private WhatsAppService $whatsapp)
    {
    }

    /**
     * Daftar angsuran yang sudah jatuh tempo dan belum lunas.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('search');

        $query = Angsuran::with(['pinjaman.anggota'])
            ->where('status', '!=', 'lunas')
            ->whereColumn('jumlah_bayar', '<', 'jumlah_tagihan')
            ->whereDate('jatuh_tempo', '<=', now()->toDateString());

        $summary = [
            'jumlah_transaksi' => (clone $query)->count(),
            'jumlah_pinjaman' => (clone $query)->distinct()->count('pinjaman_id'),
            'total_tunggakan' => (float) ((clone $query)
                ->selectRaw('COALESCE(SUM(jumlah_tagihan - jumlah_bayar), 0) as total')
                ->value('total') ?? 0),
        ];

        $angsurans = $query
            ->when($keyword, function ($query, $keyword) {
                $query->whereHas('pinjaman.anggota', function ($q) use ($keyword) {
                    $q->where('nama', 'like', "%{$keyword}%")
                      ->orWhere('nik', 'like', "%{$keyword}%")
                      ->orWhere('no_telepon', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('jatuh_tempo')
            ->paginate(10)
            ->withQueryString();

        $gatewayConfigured = $this->whatsapp->isConfigured();

        return view('whatsapp.index', compact('angsurans', 'keyword', 'summary', 'gatewayConfigured'));
    }

    /**
     * Kirim pengingat otomatis melalui gateway WhatsApp (Fonnte).
     */
    public function reminder(Angsuran $angsuran)
    {
        $data = $this->buildReminder($angsuran);

        if (! $data['success']) {
            return back()->with('error', $data['message']);
        }

        $result = $this->whatsapp->send($data['phone'], $data['pesan']);

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        $angsuran->forceFill(['wa_reminder_sent_at' => now()])->save();

        return back()->with('success', 'Pengingat WhatsApp berhasil dikirim ke '.$data['anggota']->nama.' ('.$data['phone'].').');
    }

    /**
     * Cadangan manual: buka WhatsApp dengan pesan pengingat yang sudah terisi.
     */
    public function chat(Angsuran $angsuran)
    {
        $data = $this->buildReminder($angsuran);

        if (! $data['success']) {
            return back()->with('error', $data['message']);
        }

        return redirect()->away(
            'https://wa.me/'.$data['phone'].'?text='.rawurlencode($data['pesan'])
        );
    }

    /**
     * Siapkan nomor tujuan dan isi pesan pengingat.
     *
     * @return array{success: bool, message?: string, phone?: string, pesan?: string, anggota?: \App\Models\Anggota}
     */
    private function buildReminder(Angsuran $angsuran): array
    {
        $angsuran->loadMissing('pinjaman.anggota');

        $anggota = $angsuran->pinjaman?->anggota;

        if (! $anggota) {
            return ['success' => false, 'message' => 'Data anggota untuk angsuran ini tidak ditemukan.'];
        }

        $phone = $this->normalizePhone($anggota->no_telepon);

        if (! $phone) {
            return ['success' => false, 'message' => 'Nomor WhatsApp anggota tidak tersedia. Lengkapi nomor telepon anggota terlebih dahulu.'];
        }

        $jatuhTempo = Carbon::parse($angsuran->jatuh_tempo)->startOfDay();
        $hariTerlambat = (int) $jatuhTempo->diffInDays(now()->startOfDay());
        $sisaTagihan = max(0, (float) $angsuran->jumlah_tagihan - (float) $angsuran->jumlah_bayar);

        $pesan = implode("\n", [
            'Halo Bapak/Ibu '.$anggota->nama.',',
            '',
            'Kami dari KoperasiKu ingin mengingatkan bahwa angsuran pinjaman Anda ke-'.$angsuran->angsuran_ke.' telah jatuh tempo pada '.$jatuhTempo->translatedFormat('d F Y').'.',
            'Sisa tagihan: Rp '.number_format($sisaTagihan, 0, ',', '.').'.',
            'Keterlambatan: '.$hariTerlambat.' hari.',
            '',
            'Mohon segera melakukan pembayaran. Abaikan pesan ini jika Anda sudah membayar.',
            '',
            'Terima kasih.',
        ]);

        return [
            'success' => true,
            'phone' => $phone,
            'pesan' => $pesan,
            'anggota' => $anggota,
        ];
    }

    /**
     * Ubah nomor telepon Indonesia (08xx / 8xx) menjadi format WhatsApp (62xx).
     */
    private function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }
}
