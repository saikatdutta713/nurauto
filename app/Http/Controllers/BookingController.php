<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmationMail;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ActivityLogger;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings (For Accountant/Admin).
     */
    public function index()
    {
        try {
            // Check permissions
            if (!Auth::user()->can('view-booking-list')) {
                abort(403);
            }

            $bookings = Booking::with('lead')->orderBy('created_at', 'desc')->get();
            
            $totalBookings = $bookings->count();
            
            // Calculate counts for filters
            // "Customer Created" means lead exists AND (lead has 'customer_created' meta OR booking has no lead but we assume walk-in is pending unless handled)
            // Wait, logic:
            // "New Bookings": Bookings where NO customer has been created.
            // "Customer Created": Bookings where the corresponding customer has been created.

            // Since we don't have a direct "is_customer_created" column on booking, we check relationships.
            // Case 1: Booking has lead. Check lead meta 'customer_created'.
            // Case 2: Booking is walk-in (no lead). Currently we don't track if walk-in was converted unless we link it later.
            // However, previous steps started allowing linking walk-in to user creation. 
            // If user is created from booking, does it update booking? Not explicitly yet.
            // BUT, in index.blade.php we check:
            // if($lead) $customerCreated = $lead->getMeta('customer_created');
            // For walk-in, we just showed "Create Customer".

            // Let's iterate to count (or do it in DB query for performance, but iteration is fine for now if list is small)
            $customerCreatedCount = $bookings->filter(function($booking) {
                if ($booking->lead) {
                    return $booking->lead->getMeta('customer_created');
                }
                // For walk-ins, we can't easily track this without extra meta update on conversion.
                // Assuming walk-ins are "New" until proven otherwise.
                return false; 
            })->count();

            $newBookingsCount = $totalBookings - $customerCreatedCount;

            return view('booking.index', compact('bookings', 'totalBookings', 'customerCreatedCount', 'newBookingsCount'));
        } catch (\Exception $e) {
            Log::error('Error fetching bookings: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => 'Error fetching bookings']);
        }
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create($leadUid = null)
    {
        try {
            $lead = null;
            $leads = [];

            if ($leadUid) {
                $lead = Lead::where('uid', $leadUid)->firstOrFail();
            } else {
                $leads = Lead::where('status', '!=', 'deleted')
                    ->whereDoesntHave('bookings')
                    ->orderBy('name')
                    ->get();
            }

            return view('booking.create', compact('lead', 'leads'));
        } catch (\Exception $e) {
            return back()->with('status', ['type' => 'danger', 'message' => 'Lead not found']);
        }
    }

    /**
     * Store a newly created booking in storage.
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'amount' => 'required|numeric|min:0',
                'booking_date' => 'required|date',
                'payment_mode' => 'nullable|string',
                'receipt_no' => 'nullable|string',
                'commitment_date' => 'nullable|date',
                'remarks' => 'nullable|string',
                'vehicle_model' => 'nullable|string',
                'email' => 'nullable|email',
            ];

            if ($request->customer_type === 'new') {
                $rules['new_customer_name'] = 'required|string|max:255';
                $rules['new_customer_phone'] = 'required|string|max:20'; // Removed unique check for now as it's not a lead
                $rules['lead_id'] = 'nullable';
            } else {
                $rules['lead_id'] = 'required|exists:leads,id';
            }

            $validated = $request->validate($rules);

            // Don't create Lead for new customer, just use null lead_id
            $leadId = $validated['lead_id'] ?? null;

            $status = 'confirmed';
            // Logic for Cash Payment Status
            if ($validated['payment_mode'] === 'Cash') {
                if (Auth::user()->can('collect-booking-money')) {
                    $status = 'confirmed';
                } else {
                    $status = 'pending';
                }
            }

            $booking = Booking::create([
                'uid' => (string) Str::ulid(),
                'lead_id' => $leadId,
                'amount' => $validated['amount'],
                'booking_date' => $validated['booking_date'],
                'payment_mode' => $validated['payment_mode'],
                'receipt_no' => $validated['receipt_no'],
                'commitment_date' => $validated['commitment_date'],
                'remarks' => $validated['remarks'],
                'status' => $status,
                'created_by' => auth()->id() ?? 0,
                'updated_by' => auth()->id() ?? 0,
            ]);

            // Save New Customer Details as Meta
            if ($request->customer_type === 'new') {
                $booking->setMeta('customer_name', $validated['new_customer_name']);
                $booking->setMeta('customer_phone', $validated['new_customer_phone']);
                if (!empty($validated['email'])) {
                    $booking->setMeta('customer_email', $validated['email']);
                }
            }

            if (!empty($validated['vehicle_model'])) {
                $booking->setMeta('vehicle_model', $validated['vehicle_model']);
            }

            // Send Confirmation Email ONLY if Confirmed
            if ($status === 'confirmed') {
                $lead = !empty($validated['lead_id']) ? Lead::find($validated['lead_id']) : null;
                $recipient = $validated['email'] ?? ($lead ? $lead->email : null);

                if ($recipient) {
                    Mail::to($recipient)->send(new BookingConfirmationMail($booking, $lead));
                }
            }

            $message = 'Booking created successfully.';
            if ($status === 'pending') {
                $message .= ' Status is Pending waiting for Money Collection confirmation.';
            } else {
                $message .= ' Email sent.';
            }



            ActivityLogger::log('create_booking', 'Created booking #' . $booking->uid . ' for amount: ' . $booking->amount);

            return redirect()->route('booking.index')->with('status', ['type' => 'success', 'message' => $message]); // Redirect to booking index instead of lead index

        } catch (\Exception $e) {
            Log::error('Error creating booking: ' . $e->getMessage());
            return back()->withInput()->with('status', ['type' => 'danger', 'message' => 'Error creating booking: ' . $e->getMessage()]);
        }
    }

    /**
     * Show Pending Money Collection List (For Accountant).
     */
    public function moneyCollection()
    {
        try {
            if (!Auth::user()->can('collect-booking-money')) {
                abort(403);
            }

            $bookings = Booking::with('lead')
                ->where('status', 'pending')
                ->where('payment_mode', 'Cash') // Only monitoring Cash transactions
                ->orderBy('created_at', 'desc')
                ->get();

            return view('booking.money-collection', compact('bookings'));

        } catch (\Exception $e) {
            Log::error('Error fetching money collection: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => 'Error details']);
        }
    }

    /**
     * Confirm Booking Payment.
     */
    public function confirmPayment(Request $request)
    {
        try {
            if (!Auth::user()->can('collect-booking-money')) {
                abort(403);
            }

            $booking = Booking::where('uid', $request->booking_uid)->firstOrFail();
            
            if ($booking->status !== 'pending') {
                return back()->with('status', ['type' => 'warning', 'message' => 'Booking is already processed.']);
            }

            $booking->status = 'confirmed';
            if ($request->filled('receipt_no')) {
                $booking->receipt_no = $request->receipt_no;
            }
            $booking->updated_by = auth()->id();
            $booking->save();

            // Send Email on Confirmation
            $lead = $booking->lead;
            $recipient = $booking->getMeta('customer_email') ?? ($lead ? $lead->email : null);
            $emailSent = false;

            if ($recipient) {
                Mail::to($recipient)->send(new BookingConfirmationMail($booking, $lead));
                $emailSent = true;
            }

            $message = 'Payment collected and Booking Confirmed.';
            if ($emailSent) {
                $message .= ' Confirmation Email Sent.';
            } else {
                $message .= ' No Email Sent (Email address not found).';
            }

            ActivityLogger::log('confirm_payment', 'Confirmed payment for booking #' . $booking->uid);

            return back()->with('status', ['type' => 'success', 'message' => $message]);
            
        } catch (\Exception $e) {
            Log::error('Error confirming payment: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => 'Error confirming payment']);
        }
    }
}
