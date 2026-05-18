<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Dealer;
use App\Helpers\ActivityLogger;

class VehicleController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:view-vehicle', ['only' => ['index','show']]);
         $this->middleware('permission:create-vehicle', ['only' => ['create','store']]);
         $this->middleware('permission:edit-vehicle', ['only' => ['edit','update']]);
         $this->middleware('permission:delete-vehicle', ['only' => ['destroy']]);
         $this->middleware('permission:view-sold-vehicle', ['only' => ['soldIndex']]);
         $this->middleware('permission:mark-sold-vehicle', ['only' => ['markSold']]);
    }

      public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $dealers = Dealer::orderBy('name')->get();
        $brands = \App\Models\VehicleBrand::orderBy('name')->get();
        return view('vehicle.edit', compact('vehicle', 'dealers', 'brands'));
    }

       public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'colour' => 'nullable|string|max:255',
            'chassis_no' => 'nullable|string|max:255',
            'engine_no' => 'nullable|string|max:255',
            'in_date' => 'nullable|date',
            'exshowroom' => 'nullable|numeric',
            'dealer_id' => 'nullable|exists:dealers,id',
            'payment_type' => 'nullable|string',
            'key_no' => 'nullable|string|max:100',
            'service_book_no' => 'nullable|string|max:100',
            'battery_make' => 'nullable|string|max:100',
            'battery_no' => 'nullable|string|max:100',
        ]);

        $vehicle->update($request->merge([
            'in_date' => $request->in_date ?: date('Y-m-d')
        ])->all());

        ActivityLogger::log('update_vehicle', 'Updated vehicle: ' . $vehicle->make . ' ' . $vehicle->model . ' (' . $vehicle->chassis_no . ')');

        return redirect()->route('vehicle.index')->with('success', 'Vehicle updated successfully.');
    }
    public function index()
    {
        // ✅ Show only 'Stock' vehicles
        $vehicles = Vehicle::with('dealer')
            ->where('status', 'Stock')
            ->orderBy('id', 'desc')
            ->get();
            
        $brands = \App\Models\VehicleBrand::orderBy('name')->get();
        $models = \App\Models\VehicleModel::orderBy('name')->get();
        $dealers = \App\Models\Dealer::orderBy('name')->get();
        return view('vehicle.index', compact('vehicles', 'brands', 'models', 'dealers'));
    }

    public function soldIndex()
    {
        // ✅ Show only 'Sold' vehicles
        $vehicles = Vehicle::with(['dealer', 'lead'])
            ->where('status', 'Sold')
            ->orderBy('sold_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $brands = \App\Models\VehicleBrand::orderBy('name')->get();
        $models = \App\Models\VehicleModel::orderBy('name')->get();
        $dealers = \App\Models\Dealer::orderBy('name')->get();
        
        return view('vehicle.sold', compact('vehicles', 'brands', 'models', 'dealers'));
    }

    public function markSold(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        
        $request->validate([
            'sold_date' => 'required|date',
            'lead_id' => 'nullable|exists:leads,id'
        ]);

        $vehicle->update([
            'status' => 'Sold',
            'sold_date' => $request->sold_date,
            'lead_id' => $request->lead_id
        ]);



        ActivityLogger::log('mark_vehicle_sold', 'Marked vehicle as sold: ' . $vehicle->make . ' ' . $vehicle->model . ' (' . $vehicle->chassis_no . ')');

        return redirect()->route('vehicle.index')->with('success', 'Vehicle marked as Sold.');
    }

    public function create()
    {
        $dealers = Dealer::orderBy('name')->get();
        $brands = \App\Models\VehicleBrand::orderBy('name')->get();
        return view('vehicle.create', compact('dealers', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'qty' => 'nullable|integer',
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:150',
            'colour' => 'nullable|string|max:100',
            'chassis_no' => 'required|string|max:100|unique:vehicles',
            'engine_no' => 'required|string|max:100|unique:vehicles',
            'in_date' => 'nullable|date',
            'exshowroom' => 'nullable|numeric',
            'onroad' => 'nullable|numeric',
            'days' => 'nullable|integer',
            'remarks' => 'nullable|string|max:255',
            'dealer_id' => 'nullable|exists:dealers,id',
            'payment_type' => 'nullable|string',
            'key_no' => 'nullable|string|max:100',
            'service_book_no' => 'nullable|string|max:100',
            'battery_make' => 'nullable|string|max:100',
            'battery_no' => 'nullable|string|max:100',
        ]);

        // ✅ Explicitly create only allowed fields
        Vehicle::create($request->merge([
            'in_date' => $request->in_date ?: date('Y-m-d')
        ])->only([
            'qty', 'make', 'model', 'colour', 'chassis_no', 'engine_no',
            'in_date', 'exshowroom', 'onroad', 'days', 'remarks',
            'dealer_id', 'payment_type', 'key_no', 'service_book_no',
            'battery_make', 'battery_no'
        ]));



        ActivityLogger::log('create_vehicle', 'Added new vehicle: ' . $request->make . ' ' . $request->model . ' (' . $request->chassis_no . ')');

        return redirect()->route('vehicle.index')->with('success', 'Vehicle added successfully.');
    }

    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->delete();



        ActivityLogger::log('delete_vehicle', 'Deleted vehicle: ' . $vehicle->make . ' ' . $vehicle->model . ' (' . $vehicle->chassis_no . ')');

        return redirect()->route('vehicle.index')->with('success', 'Vehicle deleted successfully.');
    }
}
