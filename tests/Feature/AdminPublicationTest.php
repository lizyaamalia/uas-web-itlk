<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\Researcher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPublicationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_dapat_melihat_daftar_dan_mencari_publikasi(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/publications')
            ->assertOk()
            ->assertSee('Daftar Publikasi')
            ->assertSee('Tambah Publikasi')
            ->assertSee('Jurnal Ilmiah')
            ->assertSee('Terbit')
            ->assertSee('Optimasi Jaringan Cerdas Berbasis Edge Computing');

        $this->actingAs($this->admin())
            ->get('/admin/publications?q=Edge+Computing')
            ->assertOk()
            ->assertSee('Optimasi Jaringan Cerdas Berbasis Edge Computing')
            ->assertDontSee('Geoteknik Lahan Basah');
    }

    public function test_admin_dapat_menambah_publikasi_dengan_peneliti(): void
    {
        $this->seed();
        $researchers = Researcher::orderBy('name')->take(2)->get();

        $this->actingAs($this->admin())
            ->get('/admin/publications/create')
            ->assertOk()
            ->assertSee('Tambah Publikasi')
            ->assertSee('Dosen Peneliti')
            ->assertSee('Terbitkan publikasi');

        $response = $this->actingAs($this->admin())->post('/admin/publications', [
            'title' => 'Publikasi Baru dari Pengujian',
            'abstract' => '',
            'year' => 2026,
            'type' => 'jurnal',
            'venue' => 'Jurnal Pengujian',
            'doi' => '10.5123/itlk.test.1',
            'file_url' => 'https://example.com/berkas.pdf',
            'researchers' => $researchers->pluck('id')->all(),
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.publications.index'))
            ->assertSessionHas('success');

        $publication = Publication::where('title', 'Publikasi Baru dari Pengujian')->firstOrFail();
        $this->assertTrue($publication->is_published);
        $this->assertSame('', $publication->abstract);
        $this->assertCount(2, $publication->researchers);
        $this->assertSame([1, 2], $publication->researchers->pluck('pivot.author_order')->all());
    }

    public function test_admin_dapat_melihat_form_edit_dan_memperbarui_publikasi(): void
    {
        $this->seed();
        $publication = Publication::with('researchers')->firstOrFail();
        $selectedIds = $publication->researchers->pluck('id')->all();
        $newResearcher = Researcher::whereNotIn('id', $selectedIds)->firstOrFail();

        $this->actingAs($this->admin())
            ->get('/admin/publications/'.$publication->id.'/edit')
            ->assertOk()
            ->assertSee('Edit Publikasi')
            ->assertSee($publication->title)
            ->assertSee('value="'.$newResearcher->id.'"', false);

        $response = $this->actingAs($this->admin())->put('/admin/publications/'.$publication->id, [
            'title' => $publication->title.' (Revisi)',
            'abstract' => $publication->abstract,
            'year' => 2026,
            'type' => 'prosiding',
            'venue' => $publication->venue,
            'doi' => $publication->doi,
            'file_url' => null,
            'researchers' => [$newResearcher->id],
        ]);

        $response->assertRedirect(route('admin.publications.index'))
            ->assertSessionHas('success');

        $publication->refresh();
        $this->assertStringEndsWith('(Revisi)', $publication->title);
        $this->assertSame('prosiding', $publication->type);
        $this->assertFalse($publication->is_published);
        $this->assertSame([$newResearcher->id], $publication->researchers()->pluck('researchers.id')->all());
    }

    public function test_admin_dapat_menghapus_publikasi(): void
    {
        $this->seed();
        $publication = Publication::firstOrFail();

        $response = $this->actingAs($this->admin())
            ->delete('/admin/publications/'.$publication->id);

        $response->assertRedirect(route('admin.publications.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('publications', ['id' => $publication->id]);
        $this->assertDatabaseMissing('publication_researcher', ['publication_id' => $publication->id]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/publications')->assertRedirect('/admin/login');
    }
}
