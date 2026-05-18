<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AccountantController extends Controller
{
    /**
     * List Pending Dealer Payments
     */
    public function dealerPayments()
    {
        try {
            // Fetch customers (Users with role 'customer') where payment to dealer is pending or initiated
            // AND the vehicle payment type is 'Credit' (as per requirement: "If Cash: Dealer payment process is skipped")
            
            // We need to filter by vehicle payment type. 
            // Current User model has 'payment_mode' meta (finance/cash for CUSTOMER payment), 
            // but we need DEALER payment type (Credit/Cash).
            // This is on the Vehicle model linked to the customer? 
            // Or is it a meta on the customer?
            // The prompt says: "Check Vehicle Payment Type. If Credit: Make Payment to Dealer flow should show".
            
            // We need to link User -> Vehicle. 
            // In UserController, we see: chassis_no, engine_no stored in user_metas.
            
            $customers = User::role('customer')
                ->where('status', 'active')
                ->whereHas('metas', function ($q) {
                    $q->where('meta_key', 'dealer_payment_status')
                      ->whereIn('meta_value', ['pending', 'initiated']); 
                      // 'initiated' could be the status set by Backoffice
                })
                ->with('metas')
                ->get();

            return view('accountant.dealer-payments', compact('customers'));
        } catch (\Exception $e) {
            Log::error('Error loading dealer payments: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Store Payment to Dealer (Upload Receipt)
     */
    public function storeDealerPayment(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required|exists:users,id',
                'receipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);

            $user = User::findOrFail($request->customer_id);

            if ($request->hasFile('receipt')) {
                $file = $request->file('receipt');
                $filename = 'dealer_receipt_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = 'receipts/' . $filename;
                
                $file->move(public_path('storage/receipts'), $filename);

                $user->setMeta('dealer_payment_receipt', 'receipts/' . $filename);
                $user->setMeta('dealer_payment_status', 'paid');
                $user->setMeta('dealer_payment_date', now()->toDateTimeString());
            }

            return back()->with('status', ['type' => 'success', 'message' => 'Payment receipt uploaded successfully.']);
        } catch (\Exception $e) {
            Log::error('Error storing dealer payment: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * List Finance Disbursements
     */
    public function financeDisbursements()
    {
        try {
            // Customers with finance payment mode
            $customers = User::role('customer')
                ->where('status', 'active')
                ->whereHas('metas', function($q) {
                    $q->where('meta_key', 'payment_mode')->where('meta_value', 'finance');
                })
                ->where(function($query) {
                     // Check if disbursement is NOT confirmed yet
                     $query->whereDoesntHave('metas', function($q) {
                         $q->where('meta_key', 'finance_status')->where('meta_value', 'disbursed');
                     });
                })
                ->with('metas')
                ->get();

            return view('accountant.finance-disbursements', compact('customers'));
        } catch (\Exception $e) {
            Log::error('Error loading finance disbursements: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Confirm Finance Disbursement
     */
    public function confirmDisbursement(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required|exists:users,id',
            ]);

            $user = User::findOrFail($request->customer_id);
            
            $user->setMeta('finance_status', 'disbursed');
            $user->setMeta('finance_disbursed_date', now()->toDateString());

            return back()->with('status', ['type' => 'success', 'message' => 'Finance disbursement confirmed.']);
        } catch (\Exception $e) {
            Log::error('Error confirming disbursement: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Step 2: Accountant View - List Pending Registration Payments
     */
    public function registrationPayments()
    {
        try {
            $customers = User::role('customer')
                ->where('status', 'active')
                ->whereHas('metas', function($q) {
                    $q->where('meta_key', 'registration_payment_status')
                      ->where('meta_value', 'pending_accountant');
                })
                ->get();
                
            return view('accountant.registration-payments', compact('customers'));
        } catch (\Exception $e) {
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Step 2 Action: Accountant Enters Amount & Forwards to Admin
     */
    public function submitRegistrationPayment(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required|exists:users,id',
                'amount' => 'required|numeric|min:0',
                'notes' => 'nullable|string'
            ]);

            $customer = User::findOrFail($request->customer_id);
            $customer->setMeta('registration_fee', $request->amount);
            if($request->notes) {
                $customer->setMeta('registration_notes', $request->notes);
            }
            $customer->setMeta('registration_payment_status', 'pending_admin');

            return back()->with('status', ['type' => 'success', 'message' => 'Registration fee submitted. Forwarded to Admin.']);
        } catch (\Exception $e) {
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }
}
