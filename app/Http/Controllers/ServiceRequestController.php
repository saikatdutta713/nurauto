<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ServiceBooking;
class ServiceRequestController extends Controller
{
public function filter(Request $request)
{
    $date = $request->query('date');

    // Fetch filtered bookings based on selected date
    $bookings = \App\Models\ServiceBooking::whereDate('service_date', $date)
        ->orderBy('service_date', 'asc')
        ->get();

    // Return only table rows (partial view)
    return view('partials.service-requests-rows', compact('bookings'))->render();
}


    public function edit($id)
{
    $booking = \App\Models\ServiceBooking::findOrFail($id);
    return view('service_requests.edit', compact('booking'));
}

      public function update(Request $request, $id)
    {
        $request->validate([
            'service_date' => 'required|date',
            'time_slot' => 'required|string|max:50',
        ]);

        $booking = ServiceBooking::findOrFail($id);
        $booking->service_date = $request->service_date;
        $booking->time_slot = $request->time_slot;
        $booking->save();

        return redirect()->route('service.requests')->with('success', 'Service time slot updated successfully!');
    }
    /**
     * Show all service requests
     */
public function index(Request $request)
{
    $allServices = $this->getAllServices();

    // Start query
    $bookingsQuery = DB::table('service_bookings')->orderBy('created_at', 'desc');

    // 🧩 Role-based filters
    if (Auth::check() && Auth::user()->hasRole('manager')) {
        $bookingsQuery->whereIn('status', ['Confirmed', 'Service Start', 'Service Done', 'Handed Over']);
    }

    if (Auth::check() && Auth::user()->hasRole('cre')) {
        $bookingsQuery->where('status', 'Requested');
    }

    // 📅 Date filter (default: today)
    $filterDate = $request->input('filter_date', now()->toDateString());
    $bookingsQuery->whereDate('service_date', $filterDate);

    // 🧾 Get results
    $bookings = $bookingsQuery->get();

    // 🔁 Process each booking
    foreach ($bookings as $booking) {
        // Decode services
        $serviceIds = json_decode($booking->services, true) ?? [];
        $booking->services_list = [];
        $booking->total_amount = 0;

        foreach ($serviceIds as $id) {
            if (isset($allServices[$id])) {
                $booking->services_list[] = [
                    'name' => $allServices[$id]['name'],
                    'price' => $allServices[$id]['price']
                ];
                $booking->total_amount += $allServices[$id]['price'];
            }
        }

        // Fetch user info
        $user = User::find($booking->user_id);
        $booking->user_name = $user->name ?? 'N/A';
        $booking->user_email = $user->email ?? 'N/A';

        // Fetch mobile number
        $userMeta = DB::table('user_metas')
            ->where('ref_parent', $booking->user_id)
            ->where('meta_key', 'phone')
            ->first();

        $booking->user_mobile = $userMeta->meta_value ?? 'N/A';
    }

    // Pass selected date to view (for showing in filter)
    return view('service_requests.index', compact('bookings', 'filterDate'));
}


    /**
     * Update status of a service booking via AJAX
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:service_bookings,id',
            'status' => 'required|string|in:Requested,Confirmed,Service Start,Service Done,Handed Over',
        ]);

        // Manager restriction
        if (Auth::check() && Auth::user()->hasRole('manager') && !in_array($request->status, ['Confirmed','Service Start','Service Done','Handed Over'])) {
            return response()->json([
                'success' => false,
                'message' => 'Manager can only change status to Confirmed or Service Start'
            ]);
        }

        // CRE restriction
        if (Auth::check() && Auth::user()->hasRole('cre') && !in_array($request->status, ['Requested', 'Confirmed'])) {
            return response()->json([
                'success' => false,
                'message' => 'CRE can only change status to Requested or Confirmed'
            ]);
        }

        $updated = DB::table('service_bookings')
            ->where('id', $request->id)
            ->update([
                'status' => $request->status,
                'updated_at' => now(),
            ]);

        if ($updated) {
            return response()->json(['success' => true, 'message' => 'Status updated successfully']);
        }

        return response()->json(['success' => false, 'message' => 'No changes made']);
    }

    /**
     * Return a single booking row for AJAX refresh
     */
    public function bookingRow($id)
    {
        $allServices = $this->getAllServices();

        $booking = DB::table('service_bookings')->where('id', $id)->first();
        if (!$booking) return '';

        // Decode services
        $serviceIds = json_decode($booking->services, true) ?? [];
        $booking->services_list = [];
        $booking->total_amount = 0;

        foreach ($serviceIds as $id) {
            if (isset($allServices[$id])) {
                $booking->services_list[] = [
                    'name' => $allServices[$id]['name'],
                    'price' => $allServices[$id]['price']
                ];
                $booking->total_amount += $allServices[$id]['price'];
            }
        }

        // User info
        $user = User::find($booking->user_id);
        $booking->user_name = $user->name ?? 'N/A';
        $booking->user_email = $user->email ?? 'N/A';

        // Fetch mobile from user_metas
        $userMeta = DB::table('user_metas')
                      ->where('ref_parent', $booking->user_id)
                      ->where('meta_key', 'phone')
                      ->first();
        $booking->user_mobile = $userMeta->meta_value ?? 'N/A';

        return view('service_requests.partials.booking_row', compact('booking'))->render();
    }

    /**
     * All services
     */
    private function getAllServices()
    {
        return [
            1 => ['name' => '1st Free Service → Shampoo wash & polish, Foam wash (₹50 extra), Brake & clutch adjust, Engine oil & filter change, Sensor checkup, O2 sensor check, Testing', 'price' => 0],
            2 => ['name' => '2nd Free Service → Same as above + Air filter check & change, Spark plug clean', 'price' => 0],
            3 => ['name' => '3rd Free Service → Same as above + Wheel greasing, Coolant check', 'price' => 0],
            4 => ['name' => 'Paid Basic → Foam wash, Wheel check & grease, Air filter check, Engine oil check & change', 'price' => 300],
            5 => ['name' => 'Paid Advanced → Includes ECU refresh, O2 sensor check, Brake oil top-up, etc.', 'price' => 350],
            6 => ['name' => 'Up to 125cc → Spark plug clean, Chain & brake adjust, Clutch adjust, Air filter clean, Brake oil top-up', 'price' => 249],
            7 => ['name' => 'Up to 160cc → Same + Handle grease, Fork oil check, ECU refresh', 'price' => 349],
            8 => ['name' => 'Up to 300cc', 'price' => 499],
            9 => ['name' => 'Up to 400cc', 'price' => 699],
            10 => ['name' => 'Foam Wash', 'price' => 50],
            11 => ['name' => 'Accelerator Cable Change', 'price' => 150],
            12 => ['name' => 'Brake Cable Change', 'price' => 200],
            13 => ['name' => 'Chain Sprocket Change', 'price' => 399],
            14 => ['name' => 'Ball Racer Change', 'price' => 249],
            15 => ['name' => 'Hydraulic Work', 'price' => 349],
            16 => ['name' => 'Wiring Check', 'price' => 100],
        ];
    }
}
