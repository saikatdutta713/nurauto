<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminPaymentController extends Controller
{
    /**
     * Combined Payment Approvals Screen for Admin
     */
    public function index()
    {
        try {
            // 1. Registration Payments (Pending Admin Approval)
            $registrationPayments = User::role('customer')
                ->where('status', 'active')
                ->whereHas('metas', function($q) {
                    $q->where('meta_key', 'registration_payment_status')
                      ->where('meta_value', 'pending_admin');
                })
                ->with('metas')
                ->get();

            // 2. Dealer Payments (Pending/Initiated) - Currently Accountant handles this, but Admin might want to see
            $dealerPayments = User::role('customer')
                ->where('status', 'active')
                ->whereHas('metas', function ($q) {
                    $q->where('meta_key', 'dealer_payment_status')
                      ->whereIn('meta_value', ['pending', 'initiated']); 
                })
                ->with('metas')
                ->get();

            // 3. Finance Disbursements (Pending) - Currently Accountant handles this
            $financeDisbursements = User::role('customer')
                ->where('status', 'active')
                ->whereHas('metas', function($q) {
                    $q->where('meta_key', 'payment_mode')->where('meta_value', 'finance');
                })
                ->where(function($query) {
                     $query->whereDoesntHave('metas', function($q) {
                         $q->where('meta_key', 'finance_status')->where('meta_value', 'disbursed');
                     });
                })
                ->with('metas')
                ->get();

            return view('admin.payment.approvals', compact('registrationPayments', 'dealerPayments', 'financeDisbursements'));
        } catch (\Exception $e) {
            Log::error('Error loading admin payment approvals: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Approve Registration Fee
     */
    public function approveRegistration(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required|exists:users,id',
            ]);

            $customer = User::findOrFail($request->customer_id);
            $customer->setMeta('registration_payment_status', 'paid');
            // Log or notify if needed
            
            return back()->with('status', ['type' => 'success', 'message' => 'Registration fee approved and marked as paid.']);
        } catch (\Exception $e) {
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }
}
