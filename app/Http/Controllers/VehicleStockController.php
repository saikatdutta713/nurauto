<?php

namespace App\Http\Controllers;

use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use Illuminate\Http\Request;

class VehicleStockController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:view-vehicle-stock', ['only' => ['index','getModelsByBrand','getStockVehicles']]);
         $this->middleware('permission:manage-vehicle-stock', ['only' => ['storeBrand','storeModel']]);
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = VehicleBrand::orderBy('name')->get();
        // Fetch all models sorted by brand name
        $models = VehicleModel::join('vehicle_brands', 'vehicle_models.vehicle_brand_id', '=', 'vehicle_brands.id')
            ->orderBy('vehicle_brands.name')
            ->orderBy('vehicle_models.name')
            ->select('vehicle_models.*')
            ->with('brand')
            ->get();

        // Calculate dynamic stock from actual Vehicle inventory (Grouped by Make and Model)
        // Calculate dynamic stock from actual Vehicle inventory (Grouped by Make and Model)
        $stockCounts = \App\Models\Vehicle::selectRaw('make, model, count(*) as total')
            ->where('status', 'Stock')
            ->groupBy('make', 'model')
            ->get();

        // Create a normalized lookup map: "MAKE|MODEL" -> total
        $stockMap = [];
        foreach ($stockCounts as $stock) {
            $key = strtoupper(trim($stock->make)) . '|' . strtoupper(trim($stock->model));
            $stockMap[$key] = $stock->total;
        }

        // Attach actual stock count to each model using normalized lookup
        foreach ($models as $model) {
            $brandName = strtoupper(trim($model->brand->name ?? ''));
            $modelName = strtoupper(trim($model->name));
            $lookupKey = $brandName . '|' . $modelName;
            
            $model->current_stock = $stockMap[$lookupKey] ?? 0;
        }

        return view('vehicle-stock.index', compact('brands', 'models'));
    }

    /**
     * Store a newly created brand in storage.
     */
    public function storeBrand(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:vehicle_brands,name|max:255',
        ]);

        VehicleBrand::create([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Brand created successfully.');
    }

    /**
     * Store a newly created model in storage.
     */
    public function storeModel(Request $request)
    {
        $request->validate([
            'vehicle_brand_id' => 'required|exists:vehicle_brands,id',
            'name' => 'required|max:255',
        ]);

        VehicleModel::create([
            'vehicle_brand_id' => $request->vehicle_brand_id,
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Model created successfully.');
    }
    public function getModelsByBrand($brandId)
    {
        $models = VehicleModel::where('vehicle_brand_id', $brandId)->orderBy('name')->get(['name']);
        return response()->json($models);
    }
    public function getStockVehicles($id)
    {
        $model = VehicleModel::with('brand')->findOrFail($id);
        $vehicles = \App\Models\Vehicle::where('make', $model->brand->name)
            ->where('model', $model->name)
            ->where('status', 'Stock')
            ->with('dealer')
            ->orderBy('in_date', 'desc')
            ->get();
        
        return response()->json([
            'brand' => $model->brand->name,
            'model' => $model->name,
            'vehicles' => $vehicles
        ]);
    }
}
