<?php

namespace Tests\Feature\Security;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ContactPerson;
use App\Models\Division;
use App\Models\KknTeam;
use App\Models\OprecCatalog;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DataPrivacyAndIdorTest extends TestCase
{
    use DatabaseTransactions;

    protected User $studentA;
    protected User $studentB;
    protected User $picA;
    protected User $picB;
    protected KknTeam $teamA;
    protected KknTeam $teamB;
    protected OprecCatalog $catalogA;
    protected OprecCatalog $catalogB;
    protected Division $divisionA;
    protected Division $divisionB;
    protected Application $applicationA;
    protected ApplicationDocument $documentA;

    protected function setUp(): void
    {
        parent::setUp();

        // Mahasiswa A
        $this->studentA = User::create([
            'name' => 'Mahasiswa A',
            'email' => 'mhs.a@ugm.ac.id',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
            'nim' => '21/00001/TK/00001',
            'faculty' => 'Fakultas Teknik',
            'major' => 'Teknologi Informasi',
        ]);

        // Mahasiswa B (penyerang / pengguna lain)
        $this->studentB = User::create([
            'name' => 'Mahasiswa B',
            'email' => 'mhs.b@ugm.ac.id',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
            'nim' => '21/00002/TK/00002',
            'faculty' => 'Fakultas Teknik',
            'major' => 'Teknik Elektro',
        ]);

        // PIC Tim A
        $this->picA = User::create([
            'name' => 'PIC Tim A',
            'email' => 'pic.a@ugm.ac.id',
            'password' => bcrypt('password'),
            'role' => 'pic',
        ]);

        // PIC Tim B (PIC tim lain yang tidak berhak)
        $this->picB = User::create([
            'name' => 'PIC Tim B',
            'email' => 'pic.b@ugm.ac.id',
            'password' => bcrypt('password'),
            'role' => 'pic',
        ]);

        // Tim A & B
        $this->teamA = KknTeam::create([
            'name' => 'Tim KKN A',
            'period' => '2026',
            'target_location' => 'Sleman',
            'pic_user_id' => $this->picA->id,
        ]);

        $this->teamB = KknTeam::create([
            'name' => 'Tim KKN B',
            'period' => '2026',
            'target_location' => 'Bantul',
            'pic_user_id' => $this->picB->id,
        ]);

        // Katalog & Divisi
        $this->catalogA = OprecCatalog::create([
            'team_id' => $this->teamA->id,
            'title' => 'OPREC Tim A',
            'deadline' => now()->addDays(7),
            'status' => 'published',
        ]);

        $this->divisionA = Division::create([
            'catalog_id' => $this->catalogA->id,
            'name' => 'Divisi Teknis A',
            'quota' => 5,
        ]);

        $this->catalogB = OprecCatalog::create([
            'team_id' => $this->teamB->id,
            'title' => 'OPREC Tim B',
            'deadline' => now()->addDays(7),
            'status' => 'published',
        ]);

        $this->divisionB = Division::create([
            'catalog_id' => $this->catalogB->id,
            'name' => 'Divisi Teknis B',
            'quota' => 5,
        ]);

        // Lamaran Mahasiswa A ke Tim A
        $this->applicationA = Application::create([
            'user_id' => $this->studentA->id,
            'team_id' => $this->teamA->id,
            'division_id' => $this->divisionA->id,
            'status' => 'pending',
            'submitted_at' => now(),
            'notes' => 'Catatan rahasia mahasiswa A',
        ]);

        // Dokumen CV Mahasiswa A
        $this->documentA = ApplicationDocument::create([
            'application_id' => $this->applicationA->id,
            'document_type' => 'cv',
            's3_key' => 'applications/' . $this->applicationA->id . '/cv_rahasia.pdf',
            'original_filename' => 'CV_Mahasiswa_A.pdf',
            'file_size_bytes' => 1024,
            'mime_type' => 'application/pdf',
        ]);
    }

    /**
     * UJI 1: Mahasiswa B TIDAK BISA melihat / mengunduh dokumen CV milik Mahasiswa A (IDOR Prevention).
     */
    public function test_other_student_cannot_view_or_download_student_document(): void
    {
        $response = $this->actingAs($this->studentB)
            ->get(route('applications.documents.download', $this->documentA->id));

        $response->assertStatus(403);
    }

    /**
     * UJI 2: PIC dari Tim B TIDAK BISA melihat / mengunduh dokumen pelamar Tim A.
     */
    public function test_unrelated_pic_cannot_view_or_download_student_document(): void
    {
        $response = $this->actingAs($this->picB)
            ->get(route('applications.documents.download', $this->documentA->id));

        $response->assertStatus(403);
    }

    /**
     * UJI 3: Pengguna Guest (belum login) ditolak dan diarahkan ke login saat mengakses dokumen.
     */
    public function test_guest_cannot_access_student_document(): void
    {
        $response = $this->get(route('applications.documents.download', $this->documentA->id));

        $response->assertRedirect(route('login'));
    }

    /**
     * UJI 4: Pemilik sah (Mahasiswa A) dan PIC Tim A BISA mengakses dokumen tersebut.
     */
    public function test_owner_and_authorized_pic_can_access_document(): void
    {
        // Mahasiswa pemilik sah
        $responseOwner = $this->actingAs($this->studentA)
            ->get(route('applications.documents.download', $this->documentA->id));
        $responseOwner->assertStatus(200);

        // PIC tim terkait
        $responsePic = $this->actingAs($this->picA)
            ->get(route('applications.documents.download', $this->documentA->id));
        $responsePic->assertStatus(200);
    }

    /**
     * UJI 5: Mahasiswa B TIDAK BISA membatalkan lamaran Mahasiswa A (IDOR Prevention pada Cancel).
     */
    public function test_other_student_cannot_cancel_application(): void
    {
        $response = $this->actingAs($this->studentB)
            ->post(route('applications.cancel', $this->applicationA->id));

        // Harus 404 karena query mengunci user_id = Auth::id()
        $response->assertStatus(404);

        $this->applicationA->refresh();
        $this->assertEquals('pending', $this->applicationA->status);
    }

    /**
     * UJI 6: PIC Tim B TIDAK BISA melihat daftar pelamar Tim A.
     */
    public function test_pic_cannot_view_applications_of_other_team(): void
    {
        $response = $this->actingAs($this->picB)
            ->get(route('pic.catalogs.applications.index', $this->catalogA->id));

        // Harus 404 karena katalog bukan milik Tim B
        $response->assertStatus(404);
    }

    /**
     * UJI 7: PIC Tim B TIDAK BISA menerima atau menolak pelamar Tim A (IDOR Acceptance/Rejection).
     */
    public function test_pic_cannot_accept_or_reject_applicant_of_other_team(): void
    {
        // Percobaan menerima oleh PIC B
        $responseAccept = $this->actingAs($this->picB)
            ->post(route('pic.applications.accept', $this->applicationA->id));

        $responseAccept->assertSessionHas('error', 'Anda tidak memiliki hak otorisasi untuk mengelola seleksi tim ini.');
        $this->applicationA->refresh();
        $this->assertEquals('pending', $this->applicationA->status);

        // Percobaan menolak oleh PIC B
        $responseReject = $this->actingAs($this->picB)
            ->post(route('pic.applications.reject', $this->applicationA->id), [
                'notes' => 'Mencoba menolak secara ilegal',
            ]);

        $responseReject->assertSessionHas('error', 'Anda tidak memiliki hak otorisasi untuk mengelola seleksi tim ini.');
        $this->applicationA->refresh();
        $this->assertEquals('pending', $this->applicationA->status);
    }

    /**
     * UJI 8: PIC Tim B TIDAK BISA mengedit atau menghapus kontak person Tim A.
     */
    public function test_pic_cannot_delete_contact_person_of_other_team(): void
    {
        $contactA = ContactPerson::create([
            'team_id' => $this->teamA->id,
            'name' => 'Kontak Rahasia Tim A',
            'phone_number' => '081234567890',
        ]);

        $response = $this->actingAs($this->picB)
            ->delete(route('pic.team.contacts.destroy', $contactA->id));

        $response->assertStatus(404);
        $this->assertDatabaseHas('contact_persons', ['id' => $contactA->id]);
    }
}
