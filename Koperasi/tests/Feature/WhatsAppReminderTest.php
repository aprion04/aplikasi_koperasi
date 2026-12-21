<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_bendahara_dapat_mengirim_pengingat_otomatis_via_fonnte(): void
    {
        config(['services.fonnte.token' => 'token-test']);

        Http::fake([
            'api.fonnte.com/*' => Http::response([
                'status' => true,
                'detail' => 'success! message in queue',
            ]),
        ]);

        $bendahara = $this->buatUser('bendahara');
        $angsuran = $this->buatAngsuran();

        $this->actingAs($bendahara)
            ->get(route('whatsapp.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Rp 545.000');

        $response = $this->actingAs($bendahara)
            ->post(route('whatsapp.reminder', $angsuran));

        $response->assertRedirect()->assertSessionHas('success');

        $this->assertNotNull($angsuran->fresh()->wa_reminder_sent_at);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request->hasHeader('Authorization', 'token-test')
                && $request['target'] === '6281234567899'
                && str_contains($request['message'], 'Budi Santoso');
        });
    }

    public function test_pengingat_tidak_dikirim_jika_token_belum_diatur(): void
    {
        config(['services.fonnte.token' => null]);

        Http::fake();

        $bendahara = $this->buatUser('bendahara');
        $angsuran = $this->buatAngsuran();

        $response = $this->actingAs($bendahara)
            ->post(route('whatsapp.reminder', $angsuran));

        $response->assertRedirect()->assertSessionHas('error');

        $this->assertNull($angsuran->fresh()->wa_reminder_sent_at);
        Http::assertNothingSent();
    }

    public function test_tombol_buka_whatsapp_manual_mengarah_ke_wa_me(): void
    {
        $bendahara = $this->buatUser('bendahara');
        $angsuran = $this->buatAngsuran();

        $response = $this->actingAs($bendahara)
            ->get(route('whatsapp.chat', $angsuran));

        $response->assertRedirect();
        $this->assertStringStartsWith(
            'https://wa.me/6281234567899?text=',
            $response->headers->get('Location')
        );
    }

    public function test_role_anggota_tidak_dapat_mengakses_halaman_reminder(): void
    {
        $anggotaUser = $this->buatUser('anggota');

        $this->actingAs($anggotaUser)
            ->get(route('whatsapp.index'))
            ->assertForbidden();
    }

    private function buatUser(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role, 'is_active' => true])->save();

        return $user;
    }

    private function buatAngsuran(): Angsuran
    {
        $anggota = Anggota::create([
            'nik' => '3201010101010099',
            'nama' => 'Budi Santoso',
            'alamat' => 'Jl. Merdeka No. 1',
            'no_telepon' => '081234567899',
            'email' => 'budi.test@example.com',
            'tanggal_bergabung' => '2025-01-15',
            'status' => 'aktif',
        ]);

        $pinjaman = Pinjaman::create([
            'anggota_id' => $anggota->id,
            'jumlah_pengajuan' => 3000000,
            'jumlah_disetujui' => 3000000,
            'bunga_persen' => 1.5,
            'tenor_bulan' => 6,
            'status' => 'disetujui',
        ]);

        return Angsuran::create([
            'pinjaman_id' => $pinjaman->id,
            'angsuran_ke' => 1,
            'jatuh_tempo' => now()->subDays(5)->toDateString(),
            'jumlah_tagihan' => 545000,
            'jumlah_bayar' => 0,
            'tanggal_bayar' => now()->subDays(5)->toDateString(),
            'status' => 'tertunggak',
        ]);
    }
}
