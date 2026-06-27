<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppReportingTest extends TestCase
{
    use RefreshDatabase;

    public function test_storing_transaction_sends_report_with_accessible_signed_pdf_link(): void
    {
        config([
            'services.fonnte.token' => 'test-token',
            'services.fonnte.target' => '120363000000000000@g.us',
        ]);
        Http::fake([
            'api.fonnte.com/send' => Http::response(['status' => true]),
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('kas.store'), [
                'kategori' => 'Iuran Anggota',
                'tipe' => 'income',
                'jumlah' => '100.000',
                'tanggal' => now()->toDateString(),
                'keterangan' => 'Iuran bulanan',
            ])
            ->assertRedirect(route('kas.index'))
            ->assertSessionHas('success')
            ->assertSessionMissing('warning');

        $pdfUrl = null;
        Http::assertSent(function ($request) use (&$pdfUrl) {
            $message = (string) $request['message'];
            preg_match('/https?:\/\/\S+/', $message, $matches);
            $pdfUrl = $matches[0] ?? null;

            return $request->url() === 'https://api.fonnte.com/send'
                && $request['target'] === '120363000000000000@g.us'
                && str_contains($message, 'LAPORAN KEUANGAN KAS')
                && str_contains($message, 'berlaku 7 hari')
                && $pdfUrl !== null;
        });

        $this->assertNotNull($pdfUrl);

        auth()->logout();
        $this->get($pdfUrl)
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_unsigned_public_report_link_is_rejected(): void
    {
        $this->get(route('kas.report.pdf'))->assertForbidden();
    }
}
