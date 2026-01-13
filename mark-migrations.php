<?php

use Illuminate\Support\Facades\DB;

// Script pour marquer les anciennes migrations comme exécutées
$migrations = [
    '0001_01_01_000000_create_users_table',
    '0001_01_01_000001_create_cache_table',
    '0001_01_01_000002_create_jobs_table',
    '2026_01_12_163139_create_absences_table',
    '2026_01_12_163139_create_employees_table',
    '2026_01_12_163140_create_actions_table',
    '2026_01_12_163140_create_services_table',
    '2026_01_12_214235_add_photo_to_employees_table',
    '2026_01_13_115656_add_deleted_at_to_employees_table',
];

foreach ($migrations as $migration) {
    DB::table('migrations')->updateOrInsert(
        ['migration' => $migration],
        ['batch' => 1, 'migration' => $migration]
    );
}

echo "Migrations marquées comme exécutées\n";
