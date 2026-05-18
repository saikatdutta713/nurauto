<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bike;
use App\Models\ServiceBooking;
use Carbon\Carbon;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class CustomerController extends Controller
{
public function downloadInvoice($id)
{
    // ✅ Fetch from correct table name
    $booking = DB::table('service_bookings')->where('id', $id)->first();
    if (!$booking) abort(404, 'Booking not found.');

    // ✅ Restrict access
    if ($booking->user_id !== Auth::id()) {
        abort(403, 'Unauthorized access.');
    }

    // ✅ Service list with names & prices
    $allServices = [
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

    // ✅ Decode service IDs from JSON
    $serviceIds = json_decode($booking->services, true);
    $booking->services_list = [];
    $booking->total_amount = 0;

    if (is_array($serviceIds)) {
        foreach ($serviceIds as $serviceId) {
            if (isset($allServices[$serviceId])) {
                $booking->services_list[] = [
                    'name' => $allServices[$serviceId]['name'],
                    'price' => $allServices[$serviceId]['price'],
                ];
                $booking->total_amount += $allServices[$serviceId]['price'];
            }
        }
    }

    // ✅ User info
    $user = User::find($booking->user_id);
    $booking->user_name = $user->name ?? 'N/A';
    $booking->user_email = $user->email ?? 'N/A';

    $userMeta = DB::table('user_metas')
        ->where('ref_parent', $booking->user_id)
        ->where('meta_key', 'phone')
        ->first();

    $booking->user_mobile = $userMeta->meta_value ?? 'N/A';

    // ✅ Generate and return PDF
    $pdf = Pdf::loadView('invoices.booking_invoice', compact('booking'))
              ->setPaper('A4', 'portrait');

    return $pdf->download('Invoice_' . $booking->id . '.pdf');
}

    /** Dashboard */
    public function dashboard()
    {
        $userId = Auth::id();
        $bikes = Bike::where('user_id', $userId)->get();
        $serviceBookings = ServiceBooking::where('user_id', $userId)->get();

        $upcomingBookings = ServiceBooking::where('user_id', $userId)
            ->where('service_date', '>=', now()->toDateString())
            ->count();

        $totalSpent = ServiceBooking::where('user_id', $userId)
            ->sum('total_cost');

        // Monthly bookings chart
        $monthlyLabels = [];
        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthName = Carbon::create()->month($i)->format('M');
            $monthlyLabels[] = $monthName;

            $monthlyData[] = ServiceBooking::where('user_id', $userId)
                ->whereMonth('created_at', $i)
                ->count();
        }

        // Services distribution chart
        $allServicesArray = [];
        foreach ($serviceBookings as $booking) {
            if (is_array($booking->services)) {
                foreach ($booking->services as $srv) {
                    $allServicesArray[] = $srv;
                }
            }
        }

        $servicesCounts = array_count_values($allServicesArray);
        $servicesLabels = ['Basic Checkup', 'Oil Change', 'Battery Check', 'Brake Service', 'Engine Tuneup', 'Wheel Alignment'];
        $servicesData = [];
        foreach ([1, 2, 3, 4, 5, 6] as $id) {
            $servicesData[] = $servicesCounts[$id] ?? 0;
        }

        return view('customer.dashboard', compact(
            'bikes', 'serviceBookings', 'upcomingBookings', 'totalSpent',
            'monthlyLabels', 'monthlyData', 'servicesLabels', 'servicesData'
        ));
    }

    /** Show My Bikes */
    public function myBike()
    {
        $bikes = Bike::where('user_id', Auth::id())->get();
        return view('customer.mybike', compact('bikes'));
    }

    /** Store a new Bike */
 public function storeBike(Request $request)
{
    $request->validate([
        'bike_name'     => 'required|string|max:255',
        'bike_number'   => 'required|string|max:20',   // ✅ NEW
        'bike_category' => 'required|string',
        'bike_model'    => 'required|string|max:255',
        'bike_cc'       => 'required|integer|min:50',
    ]);

    if ($request->bike_cc < 100 || $request->bike_cc > 2000) {
        return back()->with('error', 'Service not available for this CC range.');
    }

    Bike::create([
        'user_id'       => Auth::id(),
        'bike_name'     => $request->bike_name,
        'bike_number'   => strtoupper($request->bike_number),  // ✅ SAVE NUMBER (UPPERCASE)
        'bike_category' => $request->bike_category,
        'bike_model'    => $request->bike_model,
        'bike_cc'       => $request->bike_cc,
    ]);

    return back()->with('success', 'Bike added successfully!');
}


    /** Show Service Booking Page */
    public function service()
    {
        $bikes = Bike::where('user_id', Auth::id())->get();
        $bookings = ServiceBooking::where('user_id', Auth::id())
            ->with('bike')
            ->latest()
            ->get();

        $allServices = [
            1 => '1st Free Service → Shampoo wash & polish, Foam wash (₹50 extra), Brake & clutch adjust, Engine oil & filter change, Sensor checkup, O2 sensor check, Testing — ₹0',
            2 => '2nd Free Service → Same as above + Air filter check & change, Spark plug clean — ₹0',
            3 => '3rd Free Service → Same as above + Wheel greasing, Coolant check — ₹0',
            4 => 'Paid Basic → Foam wash, Wheel check & grease, Air filter check, Engine oil check & change — ₹300',
            5 => 'Paid Advanced → Includes ECU refresh, O2 sensor check, Brake oil top-up, etc. — ₹350',
            6 => 'Up to 125cc → Spark plug clean, Chain & brake adjust, Clutch adjust, Air filter clean, Brake oil top-up — ₹249',
            7 => 'Up to 160cc → Same + Handle grease, Fork oil check, ECU refresh — ₹349',
            8 => 'Up to 300cc → ₹499',
            9 => 'Up to 400cc → ₹699',
            10 => 'Foam Wash — ₹50',
            11 => 'Accelerator Cable Change — ₹150',
            12 => 'Brake Cable Change — ₹200',
            13 => 'Chain Sprocket Change — ₹399',
            14 => 'Ball Racer Change — ₹249',
            15 => 'Hydraulic Work — ₹349',
            16 => 'Wiring Check — ₹100',
        ];

        return view('customer.service', compact('bikes', 'bookings', 'allServices'));
    }

    /** Store Service Booking */
    public function storeService(Request $request)
    {
        $request->validate([
            'bike_id'      => 'required|exists:bikes,id',
            'service_date' => 'required|date|after_or_equal:today',
            'time_slot'    => 'required|string',
            'services'     => 'required|array|min:1',
        ]);

        $userId = Auth::id();
        $date   = $request->service_date;
        $slot   = $request->time_slot;

        // Max 25 bookings per slot per day
        $count = ServiceBooking::where('service_date', $date)
            ->where('time_slot', $slot)
            ->count();

        if ($count >= 25) {
            $nextDate = Carbon::parse($date)->addDay();
            while (ServiceBooking::where('service_date', $nextDate->toDateString())
                    ->where('time_slot', $slot)
                    ->count() >= 25) {
                $nextDate->addDay();
            }

            return back()->with('error', "Selected slot is full. Next available date for {$slot} is {$nextDate->toDateString()}");
        }

        $services = $request->services;
        $costMap = [
            1 => 0, 2 => 0, 3 => 0,
            4 => 300, 5 => 350, 6 => 499, 7 => 699,
            8 => 249, 9 => 349, 10 => 50, 11 => 150,
            12 => 200, 13 => 399, 14 => 249, 15 => 349, 16 => 100,
        ];

        $total = array_sum(array_map(fn($srv) => $costMap[$srv] ?? 0, $services));

        ServiceBooking::create([
            'user_id'      => $userId,
            'bike_id'      => $request->bike_id,
            'service_date' => $date,
            'time_slot'    => $slot,
            'services'     => $services,
            'total_cost'   => $total,
            'status'       => 'Requested',
            'invoice_url'  => 'pending',
        ]);

        return redirect()->route('customer.service')->with('success', 'Service booked successfully!');
    }

    /** AJAX: Get Slots for selected date */
    public function getSlots(Request $request)
    {
        $date = $request->input('date');
        $userId = Auth::id();

        if (!$date) return response()->json(['slots' => []]);

        $slots = [
            '09:00 - 09:30','09:30 - 10:00','10:00 - 10:30','10:30 - 11:00',
            '11:00 - 11:30','11:30 - 12:00','12:00 - 12:30','12:30 - 13:00',
            '13:00 - 13:30','13:30 - 14:00','14:00 - 14:30','14:30 - 15:00',
            '15:00 - 15:30','15:30 - 16:00','16:00 - 16:30','16:30 - 17:00',
            '17:00 - 17:30','17:30 - 18:00'
        ];

        $bookings = ServiceBooking::where('service_date', $date)->get();

        $now = Carbon::now('Asia/Kolkata');
        $today = $now->toDateString();
        $currentTime = $now->format('H:i');

        $slotsData = collect($slots)->map(function($slot) use ($bookings, $userId, $date, $today, $currentTime) {
            $startTime = explode(' - ', $slot)[0];
            $isPast = ($date === $today && $startTime <= $currentTime);

            $count = $bookings->where('time_slot', $slot)->count();
            $userHasBooked = $bookings->where('time_slot', $slot)->where('user_id', $userId)->count() > 0;

            return [
                'time' => $slot,
                'full' => $count >= 18 || $isPast,
                'booked' => $userHasBooked,
            ];
        });

        return response()->json(['slots' => $slotsData]);
    }

    /** Show My Bookings */
public function myBookings(Request $request)
{
    $query = Booking::where('uid', auth()->id());

    // APPLY DATE FILTER
    if ($request->filter_date) {
        $query->whereDate('service_date', $request->filter_date);
    }

    $bookings = $query->get();

    // your service list:
    $allServices = [
        1 => "1st Free Service",
        2 => "2nd Free Service",
        3 => "3rd Free Service",
        4 => "Paid Basic",
        5 => "Paid Advanced",
        6 => "Up to 125cc",
        7 => "Up to 160cc",
        8 => "Up to 300cc",
        9 => "Up to 400cc",
        10 => "Foam Wash",
        11 => "Accelerator Cable Change",
        12 => "Brake Cable Change",
        13 => "Chain Sprocket Change",
        14 => "Ball Racer Change",
        15 => "Hydraulic Work",
        16 => "Wiring Check",
    ];

    return view('customer.bookings', compact('bookings', 'allServices'));
}

}
