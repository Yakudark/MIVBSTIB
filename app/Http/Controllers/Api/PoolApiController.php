<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pool;
use Illuminate\Http\Request;

class PoolApiController extends Controller
{
    /**
     * Renvoie les sous-pools d’un pool principal
     */
    public function getSousPools(Request $request)
    {
        $principalId = $request->principal_id;

        if (!$principalId) {
            return response()->json(['sous_pools' => []]);
        }

        $sousPools = Pool::where('parent_id', $principalId)
            ->where('niveau', Pool::NIVEAU_SOUS_POOL)
            ->orderBy('nom')
            ->get();

        return response()->json(['sous_pools' => $sousPools]);
    }

    /**
     * Renvoie les sections d’un sous-pool
     */
    public function getSections(Request $request)
    {
        $sousPoolId = $request->sous_pool_id;

        if (!$sousPoolId) {
            return response()->json(['sections' => []]);
        }

        $sections = Pool::where('parent_id', $sousPoolId)
            ->where('niveau', Pool::NIVEAU_SECTION)
            ->orderBy('nom')
            ->get();

        return response()->json(['sections' => $sections]);
    }
}
