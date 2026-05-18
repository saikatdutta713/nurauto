<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RtoController extends Controller
{
    /**
     * RTO Agent Dashboard
     */
    public function dashboard()
    {
        try {
            $user = Auth::user();

            // Fetch customers assigned to this agent where RTO process is initiated
            $customers = User::role('customer')
                ->where('status', 'active')
                ->whereHas('metas', function($q) use ($user) {
                    $q->where('meta_key', 'rto_agent_id')->where('meta_value', $user->id);
                })
                ->with('metas')
                ->get();

            return view('rto.dashboard', compact('customers'));
        } catch (\Exception $e) {
            Log::error('Error loading RTO dashboard: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Show RTO Details for a Customer
     */
    public function show($id)
    {
        try {
            $customer = User::findOrFail($id);
            // Check access: Admin or Assigned Agent
            if (!Auth::user()->hasRole('admin')) {
                $assignedAgentId = $customer->getMeta('rto_agent_id');
                if ($assignedAgentId != Auth::id()) {
                    abort(403, 'Unauthorized access to this customer.');
                }
            }
            
            return view('rto.details', compact('customer'));
        } catch (\Exception $e) {
            Log::error('Error loading RTO details: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Upload RTO Documents and Enter Fees
     */
    public function uploadDocs(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required|exists:users,id',
                'files' => 'required|array|min:1',
                'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
                'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
                'rto_charges' => 'required|numeric|min:0',
            ]);

            $customer = User::findOrFail($request->customer_id);
            $agent = Auth::user();

            // Verify assignment
            $assignedAgentId = $customer->getMeta('rto_agent_id');
            if ($assignedAgentId != Auth::id() && !Auth::user()->hasRole('admin')) {
                abort(403, 'This customer is not assigned to you.');
            }

            $targetAgent = User::find($assignedAgentId);
            if (!$targetAgent) {
                 return back()->with('status', ['type' => 'danger', 'message' => 'Assigned agent not found.']);
            }

            // Wallet Deduction Handling
            $paymentMode = $customer->getMeta('rto_payment_mode'); // 'cash' or 'credit'
            $totalAmount = $request->rto_charges;

            // Check if fees already paid/deducted? 
            // Logic: If 'rto_fees_paid' meta exists, maybe don't deduct again? 
            // For now, assuming this submission initiates the payment/deduction.
            
            if ($paymentMode === 'credit') {
                $currentBalance = $targetAgent->wallet_balance; 
                $limit = $targetAgent->credit_limit ?? 50000; 

                // Refund logic if already paid
                if ($customer->getMeta('rto_fee_paid')) {
                    $oldAmount = (float) $customer->getMeta('rto_total_amount', 0);
                    $currentBalance -= $oldAmount;
                }

                if (($currentBalance + $totalAmount) > $limit) {
                     return back()->with('status', ['type' => 'danger', 'message' => 'Credit limit exceeded. Available credit: ' . ($limit - $currentBalance)]);
                }

                // Update Wallet
                $targetAgent->wallet_balance = $currentBalance + $totalAmount;
                $targetAgent->save();
                $customer->setMeta('rto_fee_paid', 1);
            }

            // Save Fees Info
            $customer->setMeta('rto_charges', $request->rto_charges);
            $customer->setMeta('rto_total_amount', $totalAmount);
            $customer->setMeta('rto_fees_submission_date', now()->toDateTimeString());

            // Handle File Uploads
            if ($request->hasFile('files')) {
                $uploadedFiles = [];
                foreach ($request->file('files') as $file) {
                    $filename = 'rto_' . $customer->id . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $destination = public_path('storage/rto_docs');
                    if (!file_exists($destination)) {
                        mkdir($destination, 0777, true);
                    }
                    $file->move($destination, $filename);
                    $uploadedFiles[] = 'rto_docs/' . $filename;
                }
                
                // Determine how to store multiple files. JSON encoded array in meta?
                // Or separate meta entries? 
                // Let's use JSON for 'rto_documents'
                $existingDocs = json_decode($customer->getMeta('rto_documents', '[]'), true);
                if (!is_array($existingDocs)) $existingDocs = [];
                $allDocs = array_merge($existingDocs, $uploadedFiles);
                
                $customer->setMeta('rto_documents', json_encode($allDocs));
            }

            $customer->setMeta('rto_status', 'submitted'); 

            return back()->with('status', ['type' => 'success', 'message' => 'RTO documents and fees submitted successfully.']);

        } catch (\Exception $e) {
            Log::error('Error uploading RTO docs: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }
}
