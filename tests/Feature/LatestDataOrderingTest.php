<?php

namespace Tests\Feature;

use App\Models\CashTransaction;
use App\Models\Jabatan;
use App\Models\JenisKelamin;
use App\Models\KategoriKas;
use App\Models\Member;
use App\Models\SubRanting;
use App\Models\Tingkat;
use App\Models\TipeKas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LatestDataOrderingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_members_index_shows_latest_inserted_member_first(): void
    {
        $oldMember = $this->createMember('Anggota Lama');
        $newMember = $this->createMember('Anggota Baru');

        $members = $this->get(route('members.index'))
            ->assertOk()
            ->viewData('members');

        $this->assertSame($newMember->id, $members->first()->id);
        $this->assertNotSame($oldMember->id, $members->first()->id);
    }

    public function test_kas_index_shows_latest_inserted_transaction_first(): void
    {
        $oldTransaction = $this->createCashTransaction('Transaksi Lama', now()->toDateString());
        $newTransaction = $this->createCashTransaction('Transaksi Baru', now()->subDays(10)->toDateString());

        $transactions = $this->get(route('kas.index'))
            ->assertOk()
            ->viewData('transactions');

        $this->assertSame($newTransaction->id, $transactions->first()->id);
        $this->assertNotSame($oldTransaction->id, $transactions->first()->id);
    }

    private function createMember(string $name): Member
    {
        return Member::create([
            'nama' => $name,
            'sub_ranting_id' => SubRanting::firstOrCreate(['nama_sub_ranting' => 'UMUM'])->id,
            'jabatan_id' => Jabatan::firstOrCreate(['nama_jabatan' => 'Anggota'])->id,
            'tingkat_id' => Tingkat::firstOrCreate(['nama_tingkat' => '1'])->id,
            'umur' => 20,
            'jenis_kelamin_id' => JenisKelamin::firstOrCreate(['nama' => 'Laki-laki'])->id,
        ]);
    }

    private function createCashTransaction(string $description, string $date): CashTransaction
    {
        return CashTransaction::create([
            'kategori_id' => KategoriKas::firstOrCreate(['nama_kategori' => 'Test'])->id,
            'tipe_id' => TipeKas::firstOrCreate(['nama_tipe' => 'Masuk'])->id,
            'jumlah' => 100000,
            'tanggal' => $date,
            'keterangan' => $description,
            'anggota_id' => $this->createMember('Anggota ' . $description)->id,
        ]);
    }
}
