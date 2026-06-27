<?php

namespace Tests\Feature;

use App\Models\CashTransaction;
use App\Models\Jabatan;
use App\Models\JenisKelamin;
use App\Models\KategoriKas;
use App\Models\Member;
use App\Models\SubRanting;
use App\Models\TipeKas;
use App\Models\Tingkat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasBalanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_expense_cannot_exceed_current_balance(): void
    {
        $this->storeKas('income', '100.000');

        $this->from(route('kas.create'))
            ->post(route('kas.store'), $this->kasPayload('expense', '150.000'))
            ->assertRedirect(route('kas.create'))
            ->assertSessionHasErrors('jumlah')
            ->assertSessionHas('error')
            ->assertSessionHas('warning_popup');

        $this->assertSame(1, CashTransaction::count());
        $this->assertSame(100000, $this->currentBalance());
    }

    public function test_expense_can_use_exact_available_balance(): void
    {
        $this->storeKas('income', '100.000');

        $this->post(route('kas.store'), $this->kasPayload('expense', '100.000'))
            ->assertRedirect(route('kas.index'))
            ->assertSessionHas('success');

        $this->assertSame(2, CashTransaction::count());
        $this->assertSame(0, $this->currentBalance());
    }

    public function test_update_cannot_make_balance_negative(): void
    {
        $this->storeKas('income', '100.000');
        $this->storeKas('expense', '40.000');

        $expense = CashTransaction::latest('id')->firstOrFail();

        $this->from(route('kas.index'))
            ->put(route('kas.update', $expense), $this->kasPayload('expense', '120.000'))
            ->assertRedirect(route('kas.index'))
            ->assertSessionHasErrors('jumlah')
            ->assertSessionHas('error')
            ->assertSessionHas('warning_popup');

        $this->assertSame(40000, $expense->refresh()->jumlah);
        $this->assertSame(60000, $this->currentBalance());
    }

    public function test_deleting_income_is_blocked_when_it_would_make_balance_negative(): void
    {
        $this->storeKas('income', '100.000');
        $income = CashTransaction::firstOrFail();
        $this->storeKas('expense', '70.000');

        $this->from(route('kas.index'))
            ->delete(route('kas.destroy', $income))
            ->assertRedirect(route('kas.index'))
            ->assertSessionHas('error')
            ->assertSessionHas('warning_popup');

        $this->assertDatabaseHas('uang_kas', ['id' => $income->id]);
        $this->assertSame(30000, $this->currentBalance());
    }

    public function test_kas_index_displays_zero_when_legacy_balance_is_negative(): void
    {
        $this->createKasRecord('Masuk', 100000);
        $this->createKasRecord('Keluar', 150000);

        $this->get(route('kas.index'))
            ->assertOk()
            ->assertViewHas('saldo', 0)
            ->assertViewHas('rawSaldo', -50000);
    }

    public function test_dashboard_displays_zero_when_legacy_cash_balance_is_negative(): void
    {
        $this->createKasRecord('Masuk', 100000);
        $this->createKasRecord('Keluar', 150000);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalSaldo', 0);
    }

    private function storeKas(string $type, string $amount): void
    {
        $this->post(route('kas.store'), $this->kasPayload($type, $amount))
            ->assertRedirect(route('kas.index'));
    }

    private function kasPayload(string $type, string $amount): array
    {
        return [
            'kategori' => $type === 'income' ? 'Iuran' : 'Operasional',
            'tipe' => $type,
            'jumlah' => $amount,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Test transaksi kas',
        ];
    }

    private function currentBalance(): int
    {
        $incomeIds = TipeKas::where('nama_tipe', 'Masuk')->pluck('id');
        $expenseIds = TipeKas::where('nama_tipe', 'Keluar')->pluck('id');

        return (int) CashTransaction::whereIn('tipe_id', $incomeIds)->sum('jumlah')
            - (int) CashTransaction::whereIn('tipe_id', $expenseIds)->sum('jumlah');
    }

    private function createKasRecord(string $type, int $amount): CashTransaction
    {
        return CashTransaction::create([
            'kategori_id' => KategoriKas::firstOrCreate(['nama_kategori' => 'Test'])->id,
            'tipe_id' => TipeKas::firstOrCreate(['nama_tipe' => $type])->id,
            'jumlah' => $amount,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Legacy test data',
            'anggota_id' => $this->fallbackMemberId(),
        ]);
    }

    private function fallbackMemberId(): int
    {
        return Member::firstOrCreate(
            ['nama' => 'Transaksi Umum'],
            [
                'sub_ranting_id' => SubRanting::firstOrCreate(['nama_sub_ranting' => 'UMUM'])->id,
                'jabatan_id' => Jabatan::firstOrCreate(['nama_jabatan' => 'Umum'])->id,
                'tingkat_id' => Tingkat::firstOrCreate(['nama_tingkat' => '-'])->id,
                'umur' => 0,
                'jenis_kelamin_id' => JenisKelamin::firstOrCreate(['nama' => 'Laki-laki'])->id,
            ]
        )->id;
    }
}
