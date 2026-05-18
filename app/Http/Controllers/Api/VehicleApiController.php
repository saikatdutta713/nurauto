<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleApiController extends Controller
{
    public function search(Request $request)
    {
        $term = $request->input('term');

        $vehicles = Vehicle::where('chassis_no', 'LIKE', '%' . $term . '%')
            ->select('id', 'chassis_no', 'engine_no', 'exshowroom', 'model')
            ->limit(10)
            ->get();

        return response()->json($vehicles);
    }

    public function getByChassis($chassis)
    {
        if (!$chassis) {
            return response()->json(['error' => 'Chassis number is required'], 400);
        }

        $vehicle = Vehicle::where('chassis_no', $chassis)->first();

        if (!$vehicle) {
            return response()->json(['error' => 'Vehicle not found'], 404);
        }

        return response()->json($vehicle);
    }
}
