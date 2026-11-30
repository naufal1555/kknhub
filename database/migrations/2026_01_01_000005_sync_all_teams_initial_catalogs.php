<?php

use App\Models\KknTeam;
use App\Services\KknCatalogInitializationService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $service = new KknCatalogInitializationService();
        $teams = KknTeam::doesntHave('catalogs')->get();

        foreach ($teams as $team) {
            $service->initializeTeamCatalog($team);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op: Data katalog dan divisi yang sudah terbuat tetap dipertahankan
    }
};
