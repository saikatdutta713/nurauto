<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrokerCommissionController extends Controller
{
    public function index($brokerUid)
    {
        try {
            $broker = \App\Models\Broker::where('uid', $brokerUid)->firstOrFail();
            $commissions = $broker->commissions()->orderBy('date', 'desc')->get();
            
            // Fetch Customers (Users with role 'customer')
            // Fetch Customers (Users with role 'customer') - ONLY with chassis number
            $customers = \App\Models\User::role('customer')
                ->whereHas('metas', function($q) {
                    $q->where('meta_key', 'chassis_no')->whereNotNull('meta_value')->where('meta_value', '!=', '');
                })
                ->with('metas')
                ->get()
                ->map(function($user) {
                    $chassis = $user->getMeta('chassis_no');
                    return [
                        'id' => $user->id,
                        'name_with_chassis' => $user->name . ' - ' . $chassis,
                    ];
                });

            return view('broker.commission.index', compact('broker', 'commissions', 'customers'));
        } catch (\Exception $e) {
            \Log::error('Error loading broker commissions: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    public function store(Request $request, $brokerUid)
    {
        try {
            $broker = \App\Models\Broker::where('uid', $brokerUid)->firstOrFail();
            
            $validated = $request->validate([
                'amount' => 'required|numeric|min:0',
                'description' => 'nullable|string',
                'date' => 'required|date',
                'customer_id' => 'required|exists:users,id',
                'payment_mode' => 'required|in:cash,online',
                'receipt_file' => 'nullable|required_if:payment_mode,online|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);

            $commission = $broker->commissions()->create([
                'uid' => \Illuminate\Support\Str::ulid(),
                'amount' => $validated['amount'],
                'description' => $validated['description'],
                'date' => $validated['date'],
                'customer_id' => $validated['customer_id'],
                'payment_mode' => $validated['payment_mode'],
                'receipt_file' => null, // Initial null, update after if file exists
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
                'status' => 'pending',
            ]);

            if ($request->hasFile('receipt_file')) {
                $file = $request->file('receipt_file');
                $filename = 'commission_receipt_' . $commission->id . '.' . $file->getClientOriginalExtension();
                
                // Reverting to standard public_path as requested. 
                // Matches UserController logic: public_path('storage/receipts')
                $destinationPath = public_path('storage/receipts');
                
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                
                $file->move($destinationPath, $filename);
                
                $commission->update([
                    'receipt_file' => 'receipts/' . $filename
                ]);
            }

            return back()->with('status', ['type' => 'success', 'message' => 'Commission added successfully and is pending approval.']);
        } catch (\Exception $e) {
            \Log::error('Error adding broker commission: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }  
    }

    public function pending()
    {
        try {
            $commissions = \App\Models\BrokerCommission::with('broker', 'creator', 'customer')
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->get();
            return view('broker.commission.pending', compact('commissions'));
        } catch (\Exception $e) {
            \Log::error('Error loading pending commissions: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    public function all(Request $request)
    {
        try {
            $query = \App\Models\BrokerCommission::with('broker', 'creator', 'approver', 'rejector', 'customer');

            // Filters
            if ($request->filled('broker_id')) {
                $query->where('broker_id', $request->broker_id);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('date_from')) {
                $query->where('date', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->where('date', '<=', $request->date_to);
            }

            if ($request->filled('payment_mode')) {
                $query->where('payment_mode', $request->payment_mode);
            }

            $commissions = $query->orderBy('date', 'desc')->get();
            
            $brokers = \App\Models\Broker::where('status', '!=', 'deleted')->orderBy('name')->get();

            return view('broker.commission.all', compact('commissions', 'brokers'));
        } catch (\Exception $e) {
            \Log::error('Error loading all commissions: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    public function approve($id)
    {
        try {
            $commission = \App\Models\BrokerCommission::findOrFail($id);
            $commission->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            return back()->with('status', ['type' => 'success', 'message' => 'Commission approved successfully.']);
        } catch (\Exception $e) {
            \Log::error('Error approving commission: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    public function reject($id)
    {
        try {
            $commission = \App\Models\BrokerCommission::findOrFail($id);
            $commission->update([
                'status' => 'rejected',
                'rejected_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            return back()->with('status', ['type' => 'success', 'message' => 'Commission rejected.']);
        } catch (\Exception $e) {
            \Log::error('Error rejecting commission: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }
}
