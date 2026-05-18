<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Booking;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /* ----------------------------------------------------------
     |  GET INVOICE DETAILS FOR AJAX MODAL
     ---------------------------------------------------------- */
    public function getData($id)
    {
        $booking = Booking::findOrFail($id);
        $user    = User::find($booking->user_id);

        $userMeta = DB::table('user_metas')
                    ->where('ref_parent', $booking->user_id)
                    ->where('meta_key', 'phone')
                    ->first();

        // MASTER SERVICE LIST
        $master = [
            1 => ['name'=>'1st Free Service', 'price'=>0],
            2 => ['name'=>'2nd Free Service', 'price'=>0],
            3 => ['name'=>'3rd Free Service', 'price'=>0],
            4 => ['name'=>'Paid Basic', 'price'=>300],
            5 => ['name'=>'Paid Advanced', 'price'=>350],
            6 => ['name'=>'Up to 125cc', 'price'=>249],
            7 => ['name'=>'Up to 160cc', 'price'=>349],
            8 => ['name'=>'Up to 300cc', 'price'=>499],
            9 => ['name'=>'Up to 400cc', 'price'=>699],
            10 => ['name'=>'Foam Wash', 'price'=>50],
            11 => ['name'=>'Accelerator Cable Change', 'price'=>150],
            12 => ['name'=>'Brake Cable Change', 'price'=>200],
            13 => ['name'=>'Chain Sprocket Change', 'price'=>399],
            14 => ['name'=>'Ball Racer Change', 'price'=>249],
            15 => ['name'=>'Hydraulic Work', 'price'=>349],
            16 => ['name'=>'Wiring Check', 'price'=>100],
        ];

        // FIX ARRAY/JSON ISSUE
        $serviceIDs = is_array($booking->services)
            ? $booking->services
            : json_decode($booking->services, true);

        if (!is_array($serviceIDs)) { $serviceIDs = []; }

        $services = [];
        foreach ($serviceIDs as $id) {
            if (isset($master[$id])) {
                $services[] = [
                    'name'  => $master[$id]['name'],
                    'price' => $master[$id]['price'],
                    'date'  => date('d M Y', strtotime($booking->service_date)),
                    'time'  => $booking->time_slot,
                ];
            }
        }

        return response()->json([
            'amount'   => $booking->total_amount ?? 0,
            'details'  => $booking->details ?? "",
            'name'     => $user->name ?? "N/A",
            'email'    => $user->email ?? "N/A",
            'mobile'   => $userMeta->meta_value ?? "N/A",
            'services' => $services
        ]);
    }


    /* ----------------------------------------------------------
     |  UPDATE INVOICE (AJAX) + RE-GENERATE PDF
     ---------------------------------------------------------- */
    public function updateAjax(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'amount'  => 'required|numeric',
            'details' => 'required|string',
        ]);

        $booking->total_amount = $request->amount;
        $booking->details      = $request->details;

        // GENERATE PDF
        $pdf = Pdf::loadView('invoice.template', [
            'booking' => $booking,
            'amount'  => $request->amount,
            'details' => $request->details,
        ]);

        $fileName = 'invoice-' . $id . '-' . time() . '.pdf';
        $folder   = 'invoices';
        $filePath = $folder . '/' . $fileName;

        Storage::disk('public')->makeDirectory($folder);

        Storage::disk('public')->put($filePath, $pdf->output());

        $booking->invoice_url = 'storage/' . $filePath;
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Invoice updated & PDF saved!'
        ]);
    }


    /* ----------------------------------------------------------
     |  INVOICE DISPLAY PAGE
     ---------------------------------------------------------- */
    public function generate($id)
    {
        $booking = Booking::findOrFail($id);
        return view('invoices.booking_invoice', compact('booking'));
    }
}
