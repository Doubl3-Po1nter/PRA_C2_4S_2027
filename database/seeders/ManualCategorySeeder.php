<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ManualCategorySeeder extends Seeder
{
    /**
     * Categorieën voor de 100 handleidingen uit de lokale testdatabase.
     * ID 3 en 4 (TPI Corporation 135 en 100) zijn bewust niet ingedeeld,
     * omdat hun producttype niet met zekerheid vastgesteld is.
     *
     * Deze seeder verandert alleen handleidingen zonder categorie.
     * Bestaande categorietoewijzingen worden niet overschreven.
     */
    public function run(): void
    {
        if (!DB::getSchemaBuilder()->hasTable('categories')
            || !DB::getSchemaBuilder()->hasColumn('manuals', 'category_id')) {
            throw new RuntimeException(
                'Maak eerst de categories-tabel en category_id-kolom aan met php artisan migrate.'
            );
        }

        // Controleer of dit de dataset is waarop de indeling is gebaseerd.
        $expectedModels = [
            1 => '9H.L8PLB.QPA',
            2 => 'DEZL560LMT',
            45 => 'A392G',
            53 => 'S390G',
            80 => 'L505-S5990',
            100 => 'HS8',
        ];

        foreach ($expectedModels as $id => $name) {
            if (DB::table('manuals')->where('id', $id)->value('name') !== $name) {
                throw new RuntimeException(
                    "Handleiding {$id} komt niet overeen met de aangeleverde lijst. Geen wijzigingen uitgevoerd."
                );
            }
        }

        $groups = [
            'Monitoren' => [1, 43, 44],
            'Navigatie en GPS' => [2, 7],
            'Maritieme elektronica' => [6, 11, 12, 13, 14],
            'Landbouwmachines' => [5],
            'Motoren en machines' => [8],
            'Auto-onderdelen' => [9],
            'Werkplaatsapparatuur' => [10],
            'Gitaarpedalen en effecten' => range(15, 25),
            'Muziekinstrumenten' => [26, 99],
            'Audiomixers' => range(27, 30),
            'Audio en speakers' => array_merge(range(31, 42), [98, 100]),
            'Telefoons' => range(45, 59),
            'Printers' => [60],
            'Vaste telefoons' => range(61, 77),
            'Computeraccessoires' => [78],
            'Elektrotechniek' => [79],
            'Laptops' => range(80, 91),
            'Optiek en telescopen' => range(92, 97),
        ];

        $total = 0;

        DB::transaction(function () use ($groups, &$total) {
            foreach ($groups as $name => $manualIds) {
                $categoryId = DB::table('categories')
                    ->where('name', $name)
                    ->value('id');

                if (!$categoryId) {
                    $categoryId = DB::table('categories')->insertGetId([
                        'name' => $name,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $assigned = DB::table('manuals')
                    ->whereIn('id', $manualIds)
                    ->whereNull('category_id')
                    ->update([
                        'category_id' => $categoryId,
                        'updated_at' => now(),
                    ]);

                $total += $assigned;
                $this->command?->info("{$name}: {$assigned} handleiding(en) ingedeeld");
            }
        });

        $this->command?->info("Klaar: {$total} nieuwe koppelingen. ID 3 en 4 niet ingedeeld.");
    }
}
