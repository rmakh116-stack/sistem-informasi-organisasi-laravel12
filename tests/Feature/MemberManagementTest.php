<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Management;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MemberManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_member_identity_fields_are_required(): void
    {
        $payload = $this->payload();
        unset($payload['nama'], $payload['no_induk']);

        $this->from(route('members.create'))
            ->post(route('members.store'), $payload)
            ->assertRedirect(route('members.create'))
            ->assertSessionHasErrors(['nama', 'no_induk']);

        $this->assertDatabaseCount('anggota', 0);
    }

    public function test_member_can_be_created_updated_and_deleted(): void
    {
        $this->post(route('members.store'), $this->payload())
            ->assertRedirect(route('members.create'))
            ->assertSessionHas('success');

        $member = Member::where('no_induk', '0001')->firstOrFail();
        $updated = $this->payload();
        $updated['nama'] = 'Anggota Diperbarui';

        $this->put(route('members.update', $member), $updated)
            ->assertSessionHas('success');

        $this->assertDatabaseHas('anggota', [
            'id' => $member->id,
            'nama' => 'Anggota Diperbarui',
        ]);

        $this->delete(route('members.destroy', $member))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('anggota', ['id' => $member->id]);
    }

    public function test_member_update_is_propagated_to_management_views(): void
    {
        $payload = $this->payload();
        $payload['jabatan'] = 'Ketua Ranting';

        $this->post(route('members.store'), $payload)->assertSessionHas('success');
        $member = Member::where('no_induk', '0001')->firstOrFail();

        $updated = $payload;
        $updated['nama'] = 'Nama Anggota Baru';
        $updated['no_induk'] = '0042';
        $updated['sub_ranting'] = 'Bangeran';
        $updated['jabatan'] = 'Bendahara';

        $this->put(route('members.update', $member), $updated)
            ->assertSessionHas('success');

        $member->refresh();
        $management = Management::where('member_id', $member->id)->firstOrFail();

        $this->assertSame('Nama Anggota Baru', $member->nama);
        $this->assertSame('0042', $member->no_induk);
        $this->assertSame('Bangeran', $member->subRanting->nama_sub_ranting);
        $this->assertSame('Bendahara', $management->jabatan);
        if (Schema::hasColumn('managements', 'sub_ranting')) {
            $this->assertSame('Bangeran', $management->sub_ranting);
        }
        if (Schema::hasColumn('managements', 'rayon')) {
            $this->assertSame('Bangeran', $management->rayon);
        }

        $this->get(route('members.index'))->assertSee('Nama Anggota Baru');
        $membersByRole = $this->get(route('management.index'))
            ->assertOk()
            ->viewData('membersByRole');
        $this->assertSame(
            'Nama Anggota Baru',
            $membersByRole->get('Bendahara')->first()->nama
        );
    }

    public function test_member_number_must_contain_exactly_four_digits(): void
    {
        foreach (['123', '12345', '12A4'] as $invalidNumber) {
            $payload = $this->payload();
            $payload['no_induk'] = $invalidNumber;

            $this->from(route('members.create'))
                ->post(route('members.store'), $payload)
                ->assertRedirect(route('members.create'))
                ->assertSessionHasErrors('no_induk');
        }
    }

    private function payload(): array
    {
        return [
            'nama' => 'Anggota Uji',
            'no_induk' => '0001',
            'sub_ranting' => 'Dukunanyar',
            'tingkat' => 'Warga Tingkat I',
            'umur' => 25,
            'jenis_kelamin' => 'Laki-laki',
        ];
    }
}
