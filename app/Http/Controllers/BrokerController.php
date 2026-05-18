<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Broker;
use App\Models\BrokerWork;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BrokerController extends Controller
{
    /**
     * Show the broker management page.
     */
    public function index()
    {
        try {
            $user = Auth::user();

            $query = Broker::where('status', '!=', 'deleted')
                ->orderBy('updated_at', 'desc');

            // If the logged-in user is a salesman → only show brokers created by him
            if ($user->roles->pluck('name')->contains('salesman')) {
                $query->where('created_by', $user->id);
            }

            $brokers = $query->get();

            return view('broker.index', compact('brokers'));
        } catch (\Exception $e) {
            Log::error('Error loading broker management page: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }


    /**
     * Show form to create a new broker.
     */
    public function create()
    {
        try {
            return view('broker.form');
        } catch (\Exception $e) {
            Log::error('Error loading broker create form: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Store a newly created broker with metas.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:15|unique:brokers,phone',
                'pincode' => 'nullable|digits:6',
                'gram_panchayat' => 'nullable|string|max:255',
                'area' => 'nullable|string|max:255',
                'additional_address' => 'nullable|string|max:500',
                'bank_name' => 'nullable|string|max:255',
                'account_number' => 'nullable|string|max:50',
                'ifsc_code' => 'nullable|string|max:20',
                'branch_name' => 'nullable|string|max:255',
                'upi_id' => 'nullable|string|max:100',
            ]);

            $userId = Auth::id() ?? 0;

            $broker = Broker::create([
                'uid' => (string) Str::ulid(),
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            $this->updateOrRemoveMeta($broker, 'pincode', $validated['pincode'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'gram_panchayat', $validated['gram_panchayat'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'area', $validated['area'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'additional_address', $validated['additional_address'] ?? null, $userId);

            // Bank details metas
            $this->updateOrRemoveMeta($broker, 'bank_name', $validated['bank_name'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'account_number', $validated['account_number'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'ifsc_code', $validated['ifsc_code'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'branch_name', $validated['branch_name'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'upi_id', $validated['upi_id'] ?? null, $userId);

            return redirect()->route('broker.index')->with('status', [
                'type' => 'success',
                'message' => 'Broker created successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating broker: ' . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show form to edit a broker.
     */
    public function edit($brokerUid)
    {
        try {
            $broker = Broker::where('uid', $brokerUid)->firstOrFail();
            return view('broker.form', compact('broker'));
        } catch (\Exception $e) {
            Log::error("Error loading edit form for broker UID {$brokerUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update an existing broker.
     */
    public function update(Request $request, $brokerUid)
    {
        try {
            $broker = Broker::where('uid', $brokerUid)->firstOrFail();

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => "required|string|max:15|unique:brokers,phone,{$broker->id}",
                'pincode' => 'nullable|digits:6',
                'gram_panchayat' => 'nullable|string|max:255',
                'area' => 'nullable|string|max:255',
                'additional_address' => 'nullable|string|max:500',
                'bank_name' => 'nullable|string|max:255',
                'account_number' => 'nullable|string|max:50',
                'ifsc_code' => 'nullable|string|max:20',
                'branch_name' => 'nullable|string|max:255',
                'upi_id' => 'nullable|string|max:100',
            ]);

            $userId = Auth::id() ?? 0;

            $broker->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'updated_by' => $userId,
            ]);

            $this->updateOrRemoveMeta($broker, 'pincode', $validated['pincode'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'gram_panchayat', $validated['gram_panchayat'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'area', $validated['area'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'additional_address', $validated['additional_address'] ?? null, $userId);

            // Bank details metas
            $this->updateOrRemoveMeta($broker, 'bank_name', $validated['bank_name'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'account_number', $validated['account_number'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'ifsc_code', $validated['ifsc_code'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'branch_name', $validated['branch_name'] ?? null, $userId);
            $this->updateOrRemoveMeta($broker, 'upi_id', $validated['upi_id'] ?? null, $userId);

            return redirect()->route('broker.index')->with('status', [
                'type' => 'success',
                'message' => 'Broker updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error("Error updating broker UID {$brokerUid}: " . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Helper method to update or remove meta if empty.
     */
    private function updateOrRemoveMeta(Broker $broker, string $key, $value = null, int $userId = 0)
    {
        if (!empty($value)) {
            $broker->metas()->updateOrCreate(
                ['meta_key' => $key, 'ref_parent' => $broker->id],
                [
                    'meta_value' => $value,
                    'status' => 'active',
                    'updated_by' => $userId,
                ]
            )->fill([
                'created_by' => $broker->metas()
                    ->where('meta_key', $key)
                    ->where('ref_parent', $broker->id)
                    ->value('created_by') ?? $userId,
            ])->save();
        } else {
            $meta = $broker->metas()->where('meta_key', $key)->first();
            if ($meta) {
                $meta->delete();
            }
        }
    }


    /**
     * Mark a broker as deleted (soft delete via status column).
     */
    public function destroy($brokerUid)
    {
        try {
            $broker = Broker::where('uid', $brokerUid)->first();

            if (!$broker) {
                return response()->json([
                    'success' => false,
                    'message' => 'Broker not found'
                ], 404);
            }

            $broker->status = 'deleted';
            $broker->save();

            return redirect()->route('broker.index')->with('status', [
                'type' => 'success',
                'message' => 'Broker deleted successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error("Error deleting broker UID {$brokerUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function brokerByUser()
    {
        try {
            $brokers = Broker::with('creator') // assumes Broker has creator() relation
                ->where('status', '!=', 'deleted')
                ->get();

            // group brokers by created_by and count them
            $brokerCounts = $brokers->groupBy('created_by')
                ->map(function ($group) {
                    $user = $group->first()->creator;
                    
                    if (!$user) {
                        return null;
                    }

                    return [
                        'user' => $user, // user who created
                        'total_brokers' => $group->count()
                    ];
                })
                ->filter(); // remove null entries (where creator was null)

            return view('broker.broker-by-user', compact('brokerCounts'));
        } catch (\Exception $e) {
            Log::error('Error fetching broker counts by user: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function brokerByUserList($userUid)
    {
        try {
            // find the user by UID (assuming your users table has uid column)
            $user = User::where('uid', $userUid)->firstOrFail();

            // get brokers created by this user (excluding deleted)
            $brokers = Broker::where('created_by', $user->id)
                ->where('status', '!=', 'deleted')
                ->orderBy('updated_at', 'desc')
                ->get();

            return view('broker.broker-by-user-list', compact('user', 'brokers'));
        } catch (\Exception $e) {
            Log::error("Error fetching brokers for user UID {$userUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    // Salesman requests edit
    public function requestEdit($brokerUid)
    {
        try {
            $broker = Broker::where('uid', $brokerUid)->firstOrFail();
            $userId = Auth::id();

            $broker->metas()->create([
                'meta_key' => 'edit_request',
                'meta_value' => 'pending',
                'ref_parent' => $broker->id,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            return back()->with('status', ['type' => 'success', 'message' => 'Edit request sent.']);
        } catch (\Throwable $e) {
            Log::error("Error requesting edit for broker UID {$brokerUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    // Admin approves
    public function approveEdit($brokerUid)
    {
        try {
            $broker = Broker::where('uid', $brokerUid)->firstOrFail();
            $userId = Auth::id();

            $request = $broker->metas()
                ->where('meta_key', 'edit_request')
                ->where('meta_value', 'pending')
                ->latest()
                ->first();

            if ($request) {
                $request->update([
                    'meta_value' => 'approved',
                    'updated_by' => $userId,
                ]);
            }

            return back()->with('status', ['type' => 'success', 'message' => 'Edit access approved.']);
        } catch (\Throwable $e) {
            Log::error("Error approving edit request for broker UID {$brokerUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    // Admin rejects
    public function rejectEdit($brokerUid)
    {
        try {
            $broker = Broker::where('uid', $brokerUid)->firstOrFail();
            $userId = Auth::id();
            $request = $broker->metas()
                ->where('meta_key', 'edit_request')
                ->where('meta_value', 'pending')
                ->latest()
                ->first();
            if ($request) {
                $request->update([
                    'meta_value' => 'rejected',
                    'updated_by' => $userId,
                ]);

                return back()->with('status', ['type' => 'success', 'message' => 'Edit request rejected.']);
            } else {
                return back()->with('status', ['type' => 'warning', 'message' => 'No pending edit request found.']);
            }
        } catch (\Throwable $e) {
            Log::error("Error rejecting edit request for broker UID {$brokerUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show form to add work for a broker.
     */
    public function showAddWorkForm($brokerUid)
    {
        try {
            $broker = Broker::where('uid', $brokerUid)->firstOrFail();
            return view('broker.work-form', compact('broker'));
        } catch (\Exception $e) {
            Log::error("Error loading work form for broker UID {$brokerUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Store broker work details.
     */
    public function storeWork(Request $request, $brokerUid)
    {
        try {
            $broker = Broker::where('uid', $brokerUid)->firstOrFail();

            $validated = $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'notes' => 'nullable|string|max:1000',
            ]);

            $userId = Auth::id() ?? 0;

            $work = BrokerWork::create([
                'uid' => (string) Str::ulid(),
                'broker_id' => $broker->id,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            return redirect()->route('broker.works.index')->with('status', [
                'type' => 'success',
                'message' => 'Broker work details added successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error("Error storing work for broker UID {$brokerUid}: " . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show all broker works.
     */
    public function worksIndex()
    {
        try {
            $user = Auth::user();

            $query = BrokerWork::with('broker')
                ->where('status', '!=', 'deleted')
                ->orderBy('updated_at', 'desc');

            // If the logged-in user is a salesman → only show brokers created by him
            if ($user->roles->pluck('name')->contains('salesman')) {
                $query->whereHas('broker', function ($q) use ($user) {
                    $q->where('created_by', $user->id);
                });
            }

            $works = $query->get();

            return view('broker.works-index', compact('works'));
        } catch (\Exception $e) {
            Log::error('Error loading broker works page: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * API to check broker status and update if needed.
     */
    public function checkBrokerStatusApi()
    {
        try {
            $brokers = Broker::with('latestWork')
                ->where('status', 'active')
                ->get();

            $updatedCount = 0;

            foreach ($brokers as $broker) {
                if ($broker->latestWork) {
                    $lastWorkDate = \Carbon\Carbon::parse($broker->latestWork->created_at)->timezone(config('app.timezone'));
                    $daysSinceLastWork = $lastWorkDate->diffInDays(now());

                    Log::info("Broker {$broker->id} last work at {$lastWorkDate}, days since: {$daysSinceLastWork}");

                    if ($daysSinceLastWork > 10) {
                        $broker->status = 'inactive';
                        $broker->save();
                        $updatedCount++;

                        Log::info("Broker {$broker->id} marked as inactive (no work in {$daysSinceLastWork} days).");
                    }
                } else {
                    $broker->status = 'inactive';
                    $broker->save();
                    $updatedCount++;

                    Log::info("Broker {$broker->id} has no work at all → marked as inactive.");
                }
            }

            Log::info("Broker status API check completed. {$updatedCount} brokers marked as inactive.");

            return response()->json([
                'success' => true,
                'message' => "{$updatedCount} brokers marked as inactive.",
                'updated_count' => $updatedCount
            ]);
        } catch (\Exception $e) {
            Log::error('Error in broker status API check: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}