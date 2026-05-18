<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class InsuranceController extends Controller
{
    /**
     * Insurance Agent Dashboard
     */
    public function dashboard()
    {
        try {
            $user = Auth::user();

            // Fetch customers assigned to this agent where insurance process is initiated
            $customers = User::role('customer')
                ->where('status', 'active')
                ->whereHas('metas', function($q) use ($user) {
                    $q->where('meta_key', 'insurance_agent_id')->where('meta_value', $user->id);
                })
                // Optional: Filter by status if needed, e.g. not completed
                ->with('metas')
                ->get();

            return view('insurance.dashboard', compact('customers'));
        } catch (\Exception $e) {
            Log::error('Error loading insurance dashboard: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Upload Insurance Documents
     */
    public function uploadDocs(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required|exists:users,id',
                'insurance_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
                'insurance_amount' => 'required|numeric|min:0',
            ]);

            $customer = User::findOrFail($request->customer_id);
            $agent = Auth::user();

            // Verify assignment
            $assignedAgentId = $customer->getMeta('insurance_agent_id');
            // Allow admin to upload on behalf of agent? Logic implies agent is doing it usually.
            // If admin is doing it, whose wallet do we deduct? The *assigned* agent's wallet.
            if ($assignedAgentId != Auth::id() && !Auth::user()->hasRole('admin')) {
                abort(403, 'This customer is not assigned to you.');
            }

            // Get the agent who should be charged (Assigned Agent)
            $targetAgent = User::find($assignedAgentId);
            if (!$targetAgent) {
                 return back()->with('status', ['type' => 'danger', 'message' => 'Assigned agent not found.']);
            }

            $paymentMode = $customer->getMeta('insurance_payment_mode'); // cash or credit

                if ($paymentMode === 'credit') {
                $amount = $request->insurance_amount;
                $currentBalance = $targetAgent->wallet_balance; // Amount USED (Debt)
                $limit = $targetAgent->credit_limit;

                // Check if previously paid, if so, we need to revert the old transaction first
                // to correctly calculate if the NEW amount fits in the limit.
                if ($customer->getMeta('insurance_fee_paid')) {
                    $oldAmount = (float) $customer->getMeta('insurance_amount', 0);
                    // Reversing means reducing the "Used Balance"
                    $currentBalance -= $oldAmount;
                }

                if (($currentBalance + $amount) > $limit) {
                     return back()->with('status', ['type' => 'danger', 'message' => 'Credit limit exceeded. Available credit: ' . ($limit - $currentBalance)]);
                }

                // Apply the new balance
                // If it was paid, we essentially did: Balance = (Balance - Old) + New
                // If not paid, we did: Balance = Balance + New
                $targetAgent->wallet_balance = $currentBalance + $amount;
                $targetAgent->save();
                
                $customer->setMeta('insurance_fee_paid', 1);
            }

            if ($request->hasFile('insurance_document')) {
                $file = $request->file('insurance_document');
                $filename = 'insurance_' . $customer->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                
                $file->move(public_path('storage/insurance'), $filename);

                $customer->setMeta('insurance_document', 'insurance/' . $filename);
                $customer->setMeta('insurance_status', 'docs_uploaded');
                $customer->setMeta('insurance_upload_date', now()->toDateTimeString());
                $customer->setMeta('insurance_amount', $request->insurance_amount);
            }

            return back()->with('status', ['type' => 'success', 'message' => 'Insurance documents uploaded successfully.']);

        } catch (\Exception $e) {
            Log::error('Error uploading insurance docs: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }
    /**
     * Show Insurance Details for a Customer
     */
    public function show($id)
    {
        try {
            $customer = User::findOrFail($id);
            // Check access: Admin or Assigned Agent
            if (!Auth::user()->hasRole('admin')) {
                $assignedAgentId = $customer->getMeta('insurance_agent_id');
                if ($assignedAgentId != Auth::id()) {
                    abort(403, 'Unauthorized access to this customer.');
                }
            }
            
            return view('insurance.details', compact('customer'));
        } catch (\Exception $e) {
            Log::error('Error loading insurance details: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Upload a specific document type
     */
    public function uploadSingleDoc(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required|exists:users,id',
                'document_type' => 'required|string',
                'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'insurance_amount' => 'nullable|numeric|min:0', // Required if insurance_document
            ]);

            $customer = User::findOrFail($request->customer_id);

            // Access Check
             if (!Auth::user()->hasRole('admin')) {
                $assignedAgentId = $customer->getMeta('insurance_agent_id');
                if ($assignedAgentId != Auth::id()) {
                    abort(403, 'Unauthorized.');
                }
            }

            // CREDIT DEDUCTION LOGIC FOR SINGLE DOC UPLOAD
            if ($request->document_type === 'insurance_document') {
                $assignedAgentId = $customer->getMeta('insurance_agent_id');
                $targetAgent = User::find($assignedAgentId);
                
                if ($targetAgent && $customer->getMeta('insurance_payment_mode') === 'credit') {
                    $amount = $request->input('insurance_amount', 0);
                    if ($amount > 0) {
                        $currentBalance = $targetAgent->wallet_balance; 
                        $limit = $targetAgent->credit_limit;

                        if (($currentBalance + $amount) > $limit) {
                            return back()->with('status', ['type' => 'danger', 'message' => 'Credit limit exceeded.']);
                        }

                        $targetAgent->wallet_balance += $amount;
                        $targetAgent->save();
                    }
                }
            }

            if ($request->hasFile('document')) {
                $file = $request->file('document');
                // Naming: docType_customerId_timestamp
                $filename = $request->document_type . '_' . $customer->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = 'customers/docs'; 
                
                // If it's the main insurance policy, maybe store it differently or same? 
                // Let's store all in customers/docs for consistency except maybe the main insurance doc which was in 'insurance/' earlier?
                // The previous code stored 'insurance_document' in 'storage/insurance'. 
                // Let's stick to 'storage/insurance' for insurance policy, and 'customers/docs' for others?
                // Or unify. Let's unify to 'customers/docs' for generic docs, but 'insurance' folder is fine too.
                // Requirement says "like adhaar, voter, pan". These are usually in 'customers/docs'.
                
                if ($request->document_type === 'insurance_document') {
                    $destination = public_path('storage/insurance');
                    $dbPrefix = 'insurance/';
                } else {
                    $destination = public_path('storage/customers/docs');
                    $dbPrefix = 'customers/docs/';
                }

                if (!file_exists($destination)) {
                    mkdir($destination, 0777, true);
                }

                $file->move($destination, $filename);
                $customer->setMeta($request->document_type, $dbPrefix . $filename);
                
                // If uploading insurance policy, update status
                if ($request->document_type === 'insurance_document') {
                    $customer->setMeta('insurance_status', 'policy_generated');
                    if($request->filled('insurance_amount')) {
                        $customer->setMeta('insurance_amount', $request->insurance_amount);
                    }
                }
            }

            return back()->with('status', ['type' => 'success', 'message' => humanize_text($request->document_type) . ' uploaded successfully.']);

        } catch (\Exception $e) {
            Log::error('Error uploading single doc: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Update Insurance Status
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'status' => 'required|string',
        ]);

        $customer = User::findOrFail($request->customer_id);
        $customer->setMeta('insurance_status', $request->status);

        return back()->with('status', ['type' => 'success', 'message' => 'Status updated successfully.']);
    }
}

// Helper if not exists
if (!function_exists('humanize_text')) {
    function humanize_text($text) {
        return ucwords(str_replace(['_', '-'], ' ', $text));
    }
}
