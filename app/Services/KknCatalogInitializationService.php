<?php

namespace App\Services;

use App\Models\ContactPerson;
use App\Models\Division;
use App\Models\KknTeam;
use App\Models\OprecCatalog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class KknCatalogInitializationService
{
    /**
     * Inisialisasi katalog OPREC perdana dan divisi klaster resmi UGM untuk tim KKN yang disetujui.
     */
    public function initializeTeamCatalog(KknTeam $team): OprecCatalog
    {
        return DB::transaction(function () use ($team) {
            // 1. Pastikan kontak narahubung PIC tim tersedia
            $pic = $team->pic;
            if ($pic && $team->contactPersons()->count() === 0) {
                ContactPerson::create([
                    'team_id' => $team->id,
                    'name' => $pic->name,
                    'role_title' => 'Koordinator Mahasiswa (PIC)',
                    'phone_number' => $pic->phone_number ?: '081234567890',
                    'line_id' => null,
                ]);
            }

            // 2. Jika tim sudah memiliki katalog, kembalikan katalog pertama
            $existingCatalog = $team->catalogs()->first();
            if ($existingCatalog) {
                return $existingCatalog;
            }

            // 3. Format judul dan deskripsi resmi katalog
            $catalogTitle = "OPREC Anggota Tim {$team->name}";
            if ($team->period && !str_contains($catalogTitle, $team->period)) {
                $catalogTitle .= " {$team->period}";
            }

            $catalogDesc = $team->description ?: "Unit {$team->name} membuka pendaftaran rekrutmen terbuka (OPREC) bagi seluruh mahasiswa UGM lintas fakultas dan klaster untuk periode {$team->period} dengan lokasi pengabdian di {$team->target_location}.\n\nKualifikasi:\n1. Mahasiswa aktif UGM minimal semester 6.\n2. Berkomitmen penuh mengikuti seluruh rangkaian program KKN-PPM UGM.";

            // 4. Buat katalog OPREC berstatus published (karena telah diverifikasi DPKM)
            $catalog = OprecCatalog::create([
                'team_id' => $team->id,
                'title' => $catalogTitle,
                'description' => $catalogDesc,
                'start_date' => Carbon::now(),
                'deadline' => Carbon::now()->addDays(30),
                'status' => 'published',
            ]);

            // 5. Buat 4 Divisi Klaster Standar KKN-PPM UGM
            $defaultDivisions = [
                [
                    'name' => 'Klaster Sains & Teknologi (Saintek)',
                    'job_description' => 'Program teknologi tepat guna, perbaikan infrastruktur fisik dan sanitasi lingkungan desa, digitalisasi pelayanan kelurahan, serta pemetaan potensi wilayah.',
                    'requirements' => 'Mahasiswa aktif UGM Klaster Sains & Teknologi (Fakultas Teknik, MIPA, Geografi, dll).',
                    'quota' => 6,
                ],
                [
                    'name' => 'Klaster Sosial & Humaniora (Soshum)',
                    'job_description' => 'Program penguatan kelembagaan desa, pendampingan legalitas dan digital marketing UMKM desa, edukasi hukum, literasi anak, dan pendampingan psikososial warga.',
                    'requirements' => 'Mahasiswa aktif UGM Klaster Soshum (Fakultas Ekonomika dan Bisnis, Hukum, ISIPOL, Ilmu Budaya, Psikologi, Filsafat).',
                    'quota' => 6,
                ],
                [
                    'name' => 'Klaster Medika & Kesehatan',
                    'job_description' => 'Pemeriksaan kesehatan lansia gratis, penyuluhan pencegahan stunting, pendampingan posyandu balita, dan edukasi Perilaku Hidup Bersih dan Sehat (PHBS).',
                    'requirements' => 'Mahasiswa aktif UGM Klaster Medika (Fakultas Kedokteran, Kesehatan Masyarakat, dan Keperawatan, Kedokteran Gigi, Farmasi).',
                    'quota' => 4,
                ],
                [
                    'name' => 'Klaster Agro-Fauna & Pertanian',
                    'job_description' => 'Pengembangan ketahanan pangan terpadu, penyuluhan teknik pertanian ramah lingkungan, manajemen pakan ternak/perikanan, dan pemanfaatan pekarangan desa.',
                    'requirements' => 'Mahasiswa aktif UGM Klaster Agro (Fakultas Pertanian, Peternakan, Kehutanan, Kedokteran Hewan, Teknologi Pertanian).',
                    'quota' => 4,
                ],
            ];

            foreach ($defaultDivisions as $division) {
                Division::create(array_merge($division, [
                    'catalog_id' => $catalog->id,
                ]));
            }

            return $catalog;
        });
    }
}
