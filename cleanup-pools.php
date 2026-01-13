<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Supprimer les tables s'il existent
Schema::dropIfExists('pools');

echo "Tables supprimées\n";
