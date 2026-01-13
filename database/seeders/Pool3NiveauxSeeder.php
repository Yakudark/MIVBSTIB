<?php

namespace Database\Seeders;

use App\Models\Pool;
use Illuminate\Database\Seeder;

class Pool3NiveauxSeeder extends Seeder
{
    /**
     * Créer la hiérarchie de base pour le système 3 niveaux
     * Structure :
     *   All (racine)
     *     ├─ Delta
     *     │   ├─ Delta 1
     *     │   │   ├─ Delta 1-1
     *     │   │   ├─ Delta 1-2
     *     │   │   └─ Delta 1-3
     *     │   └─ Delta 2
     *     │       ├─ Delta 2-1
     *     │       └─ Delta 2-2
     *     ├─ Epsilon
     *     │   ├─ Epsilon 1
     *     │   │   └─ Epsilon 1-1
     *     │   └─ Epsilon 2
     *     │       └─ Epsilon 2-1
     *     └─ Gamma
     *         ├─ Gamma 1
     *         │   └─ Gamma 1-1
     *         └─ Gamma 2
     *             └─ Gamma 2-1
     */
    public function run(): void
    {
        // 1. Créer la racine "All"
        $all = Pool::firstOrCreate(
            ['nom' => 'All', 'type' => Pool::TYPE_ALL],
            [
                'slug' => 'all',
                'description' => 'Pool racine - Organisation complète',
                'niveau' => Pool::NIVEAU_ALL,
                'parent_id' => null,
            ]
        );

        // 2. Créer les pools principaux
        $principals = ['Delta', 'Epsilon', 'Gamma'];

        foreach ($principals as $principalName) {
            $principal = Pool::firstOrCreate(
                ['nom' => $principalName, 'niveau' => Pool::NIVEAU_PRINCIPAL],
                [
                    'slug' => \Str::slug($principalName),
                    'description' => "Pool principal {$principalName}",
                    'type' => Pool::TYPE_PRINCIPAL,
                    'parent_id' => $all->id,
                ]
            );

            // 3. Créer les sous-pools (1, 2)
            for ($i = 1; $i <= 2; $i++) {
                $sousPoolName = "{$principalName} {$i}";
                $sousPool = Pool::firstOrCreate(
                    ['nom' => $sousPoolName, 'niveau' => Pool::NIVEAU_SOUS_POOL],
                    [
                        'slug' => \Str::slug($sousPoolName),
                        'description' => "Sous-pool {$sousPoolName}",
                        'type' => Pool::TYPE_SOUS_POOL,
                        'parent_id' => $principal->id,
                        'numero' => $i,
                    ]
                );

                // 4. Créer les sections (1-1, 1-2, 1-3 pour le premier sous-pool, 2-1, 2-2 pour le second)
                $maxSections = ($i === 1) ? 3 : 2;
                for ($j = 1; $j <= $maxSections; $j++) {
                    $sectionName = "{$principalName} {$i}-{$j}";
                    Pool::firstOrCreate(
                        ['nom' => $sectionName, 'niveau' => Pool::NIVEAU_SECTION],
                        [
                            'slug' => \Str::slug($sectionName),
                            'description' => "Section {$sectionName}",
                            'type' => Pool::TYPE_SECTION,
                            'parent_id' => $sousPool->id,
                            'numero' => $i,
                            'sous_numero' => $j,
                        ]
                    );
                }
            }
        }

        $this->command->info('✅ Structure de pools 3 niveaux créée avec succès!');

        // Afficher un résumé
        $totalPools = Pool::count();
        $principals = Pool::principal()->count();
        $sousPools = Pool::sousPool()->count();
        $sections = Pool::section()->count();

        $this->command->info("
        📊 Résumé:
        - Total de pools: {$totalPools}
        - Pools principaux: {$principals}
        - Sous-pools: {$sousPools}
        - Sections: {$sections}
        ");
    }
}
