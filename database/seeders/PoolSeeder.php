<?php

namespace Database\Seeders;

use App\Models\Pool;
use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer la hiérarchie de pools

        // Pool racine
        $all = Pool::create([
            'nom' => 'All',
            'slug' => 'all',
            'description' => 'Pool global contenant tous les services',
            'niveau' => 0,
        ]);

        // Service Delta
        $delta = Pool::create([
            'nom' => 'Delta',
            'slug' => 'delta',
            'description' => 'Service Delta',
            'parent_id' => $all->id,
            'niveau' => 1,
        ]);

        // Sous-services Delta
        $delta1 = Pool::create([
            'nom' => 'Delta 1',
            'slug' => 'delta-1',
            'description' => 'Sous-service Delta 1',
            'parent_id' => $delta->id,
            'niveau' => 2,
        ]);

        $delta2 = Pool::create([
            'nom' => 'Delta 2',
            'slug' => 'delta-2',
            'description' => 'Sous-service Delta 2',
            'parent_id' => $delta->id,
            'niveau' => 2,
        ]);

        // Sections de Delta 1
        $delta12 = Pool::create([
            'nom' => 'Delta 1-2',
            'slug' => 'delta-1-2',
            'description' => 'Section Delta 1-2',
            'parent_id' => $delta1->id,
            'niveau' => 3,
        ]);

        $delta13 = Pool::create([
            'nom' => 'Delta 1-3',
            'slug' => 'delta-1-3',
            'description' => 'Section Delta 1-3',
            'parent_id' => $delta1->id,
            'niveau' => 3,
        ]);

        // Service Epsilon
        $epsilon = Pool::create([
            'nom' => 'Epsilon',
            'slug' => 'epsilon',
            'description' => 'Service Epsilon',
            'parent_id' => $all->id,
            'niveau' => 1,
        ]);

        $epsilon1 = Pool::create([
            'nom' => 'Epsilon 1',
            'slug' => 'epsilon-1',
            'description' => 'Sous-service Epsilon 1',
            'parent_id' => $epsilon->id,
            'niveau' => 2,
        ]);

        // Assigner des responsables si des employés existent
        if (Employee::withRole('DM')->exists()) {
            $delta->update(['responsable_id' => Employee::withRole('DM')->first()->id]);
            $epsilon->update(['responsable_id' => Employee::withRole('DM')->skip(1)->first()?->id]);
        }

        if (Employee::withRole('EM')->exists()) {
            $delta1->update(['responsable_id' => Employee::withRole('EM')->first()->id]);
            $epsilon1->update(['responsable_id' => Employee::withRole('EM')->skip(1)->first()?->id]);
        }

        if (Employee::withRole('PM')->exists()) {
            $delta12->update(['responsable_id' => Employee::withRole('PM')->first()->id]);
            $delta13->update(['responsable_id' => Employee::withRole('PM')->skip(1)->first()?->id]);
        }

        echo "Hiérarchie de pools créée avec succès!\n";
    }
}
