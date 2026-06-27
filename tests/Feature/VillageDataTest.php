<?php

namespace Tests\Feature;

use App\Models\SubRanting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VillageDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_villages_match_dukun_district_list(): void
    {
        $this->assertSame(
            config('org.villages'),
            SubRanting::query()->orderBy('nama_sub_ranting')->pluck('nama_sub_ranting')->all()
        );
        $this->assertCount(26, config('org.villages'));
    }

    public function test_member_cannot_use_village_outside_dukun_district(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('members.create'))
            ->post(route('members.store'), [
                'nama' => 'Anggota Uji',
                'no_induk' => 'NI-DESA-001',
                'sub_ranting' => 'Desa Tidak Valid',
                'tingkat' => 'Warga Tingkat I',
                'umur' => 25,
                'jenis_kelamin' => 'Laki-laki',
            ])
            ->assertRedirect(route('members.create'))
            ->assertSessionHasErrors('sub_ranting');

        $this->assertDatabaseMissing('sub_ranting', [
            'nama_sub_ranting' => 'Desa Tidak Valid',
        ]);
    }
}
