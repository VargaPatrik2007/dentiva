<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * A rendelő valódi szolgáltatásai (a témakijelölő alapján).
     */
    public function run(): void
    {
        $services = [
            ['name' => 'Általános fogászati vizsgálat', 'description' => 'Átfogó állapotfelmérés és kezelési terv.', 'duration_minutes' => 30, 'price' => 12000],
            ['name' => 'Fogkő-eltávolítás', 'description' => 'Ultrahangos fogkő-eltávolítás és polírozás.', 'duration_minutes' => 45, 'price' => 18000],
            ['name' => 'Fogtömés', 'description' => 'Esztétikus, fogszínű tömés.', 'duration_minutes' => 45, 'price' => 22000],
            ['name' => 'Foghúzás', 'description' => 'Egyszerű foghúzás helyi érzéstelenítéssel.', 'duration_minutes' => 30, 'price' => 20000],
            ['name' => 'Gyökérkezelés', 'description' => 'A fog belsejének tisztítása és lezárása.', 'duration_minutes' => 90, 'price' => 45000],
            ['name' => 'Fogpótlás (korona)', 'description' => 'Sérült fog helyreállítása koronával.', 'duration_minutes' => 60, 'price' => 90000],
            ['name' => 'Implantátum', 'description' => 'Hiányzó fog pótlása beültetett műgyökérrel.', 'duration_minutes' => 90, 'price' => 250000],
            ['name' => 'Fogfehérítés', 'description' => 'Rendelői fogfehérítés néhány árnyalattal világosabb mosolyért.', 'duration_minutes' => 60, 'price' => 60000],
        ];

        foreach ($services as $service) {
            Service::factory()->create($service);
        }
    }
}
