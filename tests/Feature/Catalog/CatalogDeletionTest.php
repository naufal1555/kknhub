<?php

namespace Tests\Feature\Catalog;

use App\Models\Application;
use App\Models\Division;
use App\Models\KknTeam;
use App\Models\OprecCatalog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CatalogDeletionTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;
    private User $pic;
    private User $otherPic;
    private KknTeam $team;
    private KknTeam $otherTeam;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'email' => 'admin.hapus@ugm.ac.id']);
        $this->pic = User::factory()->create(['role' => 'pic', 'email' => 'pic.hapus@ugm.ac.id']);
        $this->otherPic = User::factory()->create(['role' => 'pic', 'email' => 'pic.lain@ugm.ac.id']);

        $this->team = KknTeam::create([
            'name' => 'KKN Tim Hapus',
            'period' => '2026',
            'target_location' => 'Sleman, DIY',
            'pic_user_id' => $this->pic->id,
        ]);

        $this->otherTeam = KknTeam::create([
            'name' => 'KKN Tim Lain',
            'period' => '2026',
            'target_location' => 'Bantul, DIY',
            'pic_user_id' => $this->otherPic->id,
        ]);
    }

    private function makePublishedCatalog(KknTeam $team, string $title, int $quota = 2): OprecCatalog
    {
        $catalog = OprecCatalog::create([
            'team_id' => $team->id,
            'title' => $title,
            'status' => 'published',
            'deadline' => Carbon::now()->addDays(7),
        ]);

        Division::create([
            'catalog_id' => $catalog->id,
            'name' => 'Divisi Uji Hapus',
            'quota' => $quota,
        ]);

        return $catalog;
    }

    public function test_admin_can_delete_published_catalog(): void
    {
        $catalog = $this->makePublishedCatalog($this->team, 'Katalog Published Untuk Dihapus Admin');

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.catalogs.destroy', $catalog->id));

        $response->assertRedirect(route('admin.catalogs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('oprec_catalogs', ['id' => $catalog->id]);
        // Divisi ikut terhapus lewat cascade
        $this->assertDatabaseMissing('divisions', ['catalog_id' => $catalog->id]);
    }

    public function test_pic_can_delete_own_published_catalog(): void
    {
        $catalog = $this->makePublishedCatalog($this->team, 'Katalog Published Milik PIC');

        $response = $this->actingAs($this->pic)
            ->delete(route('pic.catalogs.destroy', $catalog->id));

        $response->assertRedirect(route('pic.catalogs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('oprec_catalogs', ['id' => $catalog->id]);
        $this->assertDatabaseMissing('divisions', ['catalog_id' => $catalog->id]);
    }

    public function test_pic_cannot_delete_catalog_of_another_team(): void
    {
        $catalog = $this->makePublishedCatalog($this->otherTeam, 'Katalog Milik Tim Lain');

        $response = $this->actingAs($this->pic)
            ->delete(route('pic.catalogs.destroy', $catalog->id));

        $response->assertNotFound();

        $this->assertDatabaseHas('oprec_catalogs', ['id' => $catalog->id]);
    }

    public function test_mahasiswa_cannot_delete_catalog(): void
    {
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa', 'email' => 'mhs.hapus@ugm.ac.id']);
        $catalog = $this->makePublishedCatalog($this->team, 'Katalog Tidak Boleh Dihapus Mahasiswa');

        $this->actingAs($mahasiswa)
            ->delete(route('pic.catalogs.destroy', $catalog->id))
            ->assertForbidden();

        $this->actingAs($mahasiswa)
            ->delete(route('admin.catalogs.destroy', $catalog->id))
            ->assertForbidden();

        $this->assertDatabaseHas('oprec_catalogs', ['id' => $catalog->id]);
    }

    public function test_deleting_catalog_also_removes_related_applications(): void
    {
        $catalog = $this->makePublishedCatalog($this->team, 'Katalog Dengan Lamaran');
        $division = $catalog->divisions()->first();

        $mahasiswa = User::factory()->create(['role' => 'mahasiswa', 'email' => 'mhs.lamar.hapus@ugm.ac.id']);

        $application = Application::create([
            'user_id' => $mahasiswa->id,
            'team_id' => $this->team->id,
            'division_id' => $division->id,
            'status' => 'pending',
            'submitted_at' => Carbon::now(),
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.catalogs.destroy', $catalog->id))
            ->assertRedirect(route('admin.catalogs.index'));

        $this->assertDatabaseMissing('oprec_catalogs', ['id' => $catalog->id]);
        $this->assertDatabaseMissing('applications', ['id' => $application->id]);
    }

    public function test_deleted_catalog_is_not_recreated_when_public_catalog_is_opened(): void
    {
        $catalog = $this->makePublishedCatalog($this->team, 'Katalog Dihapus Tidak Boleh Hidup Lagi');

        $this->actingAs($this->admin)
            ->delete(route('admin.catalogs.destroy', $catalog->id))
            ->assertRedirect(route('admin.catalogs.index'));

        // Buka halaman katalog publik dua kali: katalog yang sudah dihapus harus tetap hilang.
        $this->get(route('catalog.index'))->assertOk();
        $this->get(route('catalog.index'))->assertOk();

        $this->assertDatabaseMissing('oprec_catalogs', ['title' => 'Katalog Dihapus Tidak Boleh Hidup Lagi']);
        $this->assertSame(0, OprecCatalog::where('team_id', $this->team->id)->count());
    }
}
