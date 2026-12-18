<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LamCenter;
use App\Models\Center;

class LamCenterController extends Controller
{
    public function getCityForWhatsapp(Request $request)
    {
        try {
            $centers = LamCenter::join('cities', 'lam_centers.city_id', '=', 'cities.id')
                ->select('cities.name', 'cities.id')
                ->where('lam_centers.status', "1")
                ->groupBy('lam_centers.city_id')
                ->orderBy('cities.name', 'asc')
                ->paginate(9, ['*'], 'page', $request->get('page', 1));
            return response()->json($centers, 200);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => 'Database error occurred'], 500);
        }
    }

    public function getCenterForWhatsapp($city_id, Request $request)
    {
        try {
            $centers = LamCenter::join('centers', 'lam_centers.center_id', '=', 'centers.id')
                ->select('centers.name', 'centers.id')
                ->where('lam_centers.city_id', $city_id)
                ->where('lam_centers.status', "1")
                ->orderBy('centers.name', 'asc')
                ->paginate(9, ['*'], 'page', $request->get('page', 1));
            return response()->json($centers, 200);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => 'Database error occurred'], 500);
        }
    }
}
