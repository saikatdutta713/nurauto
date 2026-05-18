<?php

namespace App\Http\Controllers;

use App\Models\Followup;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Helpers\ActivityLogger;

class FollowupController extends Controller
{
    /**
     * Display a listing of the followups for a lead.
     */
    public function index($leadUid)
    {
        try {
            Log::info("Fetching lead by UID: {$leadUid}");

            $lead = Lead::where('uid', $leadUid)->firstOrFail();

            Log::info("Lead found", ['lead_id' => $lead->id, 'lead_uid' => $lead->uid]);

            $followups = Followup::where('ref_parent', $lead->id)
                ->with('metas')
                ->latest()
                ->paginate(15);

            Log::info("Followups loaded", [
                'count' => $followups->count(),
                'ids'   => $followups->pluck('id')->toArray()
            ]);

            return view('followup.index', compact('lead', 'followups'));
        } catch (\Exception $e) {
            Log::error("Error fetching followups for lead UID {$leadUid}: " . $e->getMessage());

            return redirect()->route('leads.index')->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }


    /**
     * Show the form for creating a new followup.
     */
    public function create($leadUid)
    {
        try {
            $lead = Lead::where('uid', $leadUid)->firstOrFail();

            // Dropdown values
            $ratings = ['Hot', 'Cold', 'Lead Cancel'];
            $statuses = [
                'next_followup' => 'Next Followup',
                'deal_final'   => 'Deal Final',
                'deal_cancel' => 'Deal Cancel',
                'interensted'   => 'Interested',
                'not_interested' => 'Not Interested',
                'invalid'      => 'Invalid',
                'phone_not_recieved' => 'Phone Not Received',
                'call_not_connected' => 'Call Not Connected',
                'call_cut' => 'Call Cut',
            ];

            return view('followup.create', compact('lead', 'ratings', 'statuses'));
        } catch (\Exception $e) {
            return redirect()->route('lead.index')->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Store a newly created followup in storage.
     */
    public function store(Request $request, $leadUid)
    {
        try {
            $lead = Lead::where('uid', $leadUid)->firstOrFail();

            $request->validate([
                'rating'        => 'required|string|max:255',
                'status'        => 'nullable|string|max:255',
                'notes'         => 'nullable|string',
                'followup_date' => 'nullable|date',
            ]);

            $followup = $lead->followups()->create([
                'uid'        => (string) Str::ulid(),
                'rating'     => $request->rating,
                'status'     => $request->status ?? 'next_followup',
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // Save metas
            if ($request->filled('notes')) {
                $followup->setMeta('notes', $request->notes);
            }
            if (
                $request->filled('followup_date')
                && !in_array($request->status, ['deal_final', 'deal_cancel'])
            ) {
                $followup->setMeta('followup_date', $request->followup_date);
            }

            // Log activity
            ActivityLogger::log('add_followup', "Added followup for lead: {$lead->name} - Status: {$request->status}");

            return redirect()->route('lead.index')
                ->with('status', [
                'type' => 'success',
                'message' => 'Followup created successfully.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('lead.index')
                ->with('error', 'Lead not found.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

}