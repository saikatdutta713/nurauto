<?php

namespace App\Http\Controllers;

use App\Models\Followup;
use App\Models\Lead;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Task;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $today = Carbon::today()->toDateString();

            // Total Leads
            $totalLeads = Lead::where('status', '!=', 'deleted')->count();
            $todayTotalLeads = Lead::where('status', '!=', 'deleted')->whereDate('created_at', $today)->count();

            // Today new leads
            $todayNewLeads = Lead::where('status', '!=', 'deleted')->whereDate('created_at', $today)->doesntHave('followups')->count();

            // Total Leads created by current user (excluding deleted)
            $userTotalLeads = Lead::where('created_by', Auth::id())
                ->where('status', '!=', 'deleted')
                ->count();

            // Today Followups / Deals
            $todayDealFinals = Followup::with('lead')->todayDealFinal()->get();
            $todayDealCancels = Followup::with('lead')->todayDealCancel()->get();
            // $todayFollowups   = Followup::with('lead')->todayCreated()->get();

            // Today Followups / Deals By User
            $todayFollowups = Followup::with('lead')->whereHas('metas', function ($query) use ($today) {
                $query->where('meta_key', 'followup_date')->whereDate('meta_value', $today);
            })->whereDoesntHave('metas', function ($query) use ($today) {
                $query->where('meta_key', 'followup_date')->whereDate('meta_value', '>', $today);
            })->where('status', '!=', 'deleted')->groupBy('id');

            // Overdue followups (before today)
            $todayOverdueCount = Lead::where('status', '!=', 'deleted')
                ->whereHas('followups.metas', function ($query) {
                    $query->where('meta_key', 'followup_date');
                })
                ->whereDoesntHave('followups', function ($query) {
                    $query->where('status', 'deal_final');
                })
                ->whereDoesntHave('followups', function ($query) {
                    $query->where('status', 'deal_cancel');
                })
                ->whereDoesntHave('followups.metas', function ($query) use ($today) {
                    $query->where('meta_key', 'followup_date')
                        ->where('meta_value', '>=', $today);
                })
                ->whereHas('followups.metas', function ($query) use ($today) {
                    $query->where('meta_key', 'followup_date')
                        ->where('meta_value', '<', $today);
                })
                ->count();

            // Lead Categories (Hot, Cold, Deal Cancel, Other)
            $totalFollowups = Followup::count();

            // Count leads with at least one Hot followup
            $hotLeads = Lead::where('status', '!=', 'deleted')->whereHas('followups', function ($query) {
                    $query->where('rating', 'Hot');
                })
                ->count();

            // Count leads with at least one Cold followup
            $coldLeads = Lead::where('status', '!=', 'deleted')->whereHas('followups', function ($query) {
                    $query->where('rating', 'Cold');
                })
                ->count();

            // Count leads with at least one Deal Cancel followup
            $dealCancel = Lead::where('status', '!=', 'deleted')->whereHas('followups', function ($query) {
                    $query->where('status', 'deal_cancel');
                })
                ->count();

            // All leads that have followups
            $totalLeadsWithFollowups = Lead::where('status', '!=', 'deleted')->whereHas('followups')->count();

            $otherLeads = $totalFollowups - ($hotLeads + $coldLeads + $dealCancel);

            // Count leads that have at least one "Hot" followup
            $userHotLeads = Lead::where('status', '!=', 'deleted')->where('created_by', Auth::id())
                ->whereHas('followups', function ($query) {
                    $query->where('rating', 'Hot');
                })
                ->count();

            $userColdLeads = Lead::where('status', '!=', 'deleted')->where('created_by', Auth::id())
                ->whereHas('followups', function ($query) {
                    $query->where('rating', 'Cold');
                })
                ->count();

            $userDealCancel = Lead::where('status', '!=', 'deleted')->where('created_by', Auth::id())
                ->whereHas('followups', function ($query) {
                    $query->where('status', 'deal_cancel');
                })
                ->count();

            $userOtherLeads = $userTotalLeads - ($userHotLeads + $userColdLeads + $userDealCancel);


            // Percentages
            $hotPercentage        = $totalFollowups > 0 ? round(($hotLeads / $totalFollowups) * 100, 2) : 0;
            $coldPercentage       = $totalFollowups > 0 ? round(($coldLeads / $totalFollowups) * 100, 2) : 0;
            $dealCancelPercentage = $totalFollowups > 0 ? round(($dealCancel / $totalFollowups) * 100, 2) : 0;
            $otherLeadsPercentage = $totalFollowups > 0 ? round(($otherLeads / $totalFollowups) * 100, 2) : 0;

            $userHotPercentage        = $userTotalLeads > 0 ? round(($userHotLeads / $userTotalLeads) * 100, 2) : 0;
            $userColdPercentage       = $userTotalLeads > 0 ? round(($userColdLeads / $userTotalLeads) * 100, 2) : 0;
            $userDealCancelPercentage = $userTotalLeads > 0 ? round(($userDealCancel / $userTotalLeads) * 100, 2) : 0;
            $userOtherLeadsPercentage = $userTotalLeads > 0 ? round(($userOtherLeads / $userTotalLeads) * 100, 2) : 0;

            $leadStages = Lead::with('latestFollowup')
            ->where('status', '!=', 'deleted')
            ->get()
            ->groupBy(function ($lead) {
                if ($lead->latestFollowup) {
                    return $this->formatStatusLabel($lead->latestFollowup->status);
                }
                return 'New'; // Leads without follow-ups
            });

            $labels = $leadStages->keys()->toArray(); // Convert to plain array
            $data   = $leadStages->map(fn($group) => $group->count())->values()->toArray();
            

            $chartData = [
                'labels' => $labels,
                'data'   => $data,
            ];         

            $todayTotalTasks = 0;

            // Aged Stock Alert (> 90 Days)
            $agedVehiclesCount = Vehicle::where('status', 'Stock')
                ->where('in_date', '<', Carbon::now()->subDays(90))
                ->count();

            if (Auth::user()->hasRole('admin')) {
                $todayTotalTasks = Task::whereDate('created_at', $today)
                ->where('status', '!=', 'deleted')
                ->count();
                
            } else {
                $todayTotalTasks = Task::whereDate('created_at', $today)
                ->where('status', '!=', 'deleted')
                ->whereHas('metas', function ($query) {
                    $query->where('meta_key', 'assigned_to')
                        ->where('meta_value', Auth::id());
                })
                ->count();
            }

            return view('dashboard', compact(
                'totalLeads',
                'todayTotalLeads',
                'todayNewLeads',
                'userTotalLeads',
                'todayDealFinals',
                'todayDealCancels',
                'todayFollowups',
                'todayOverdueCount',
                'hotLeads',
                'userHotLeads',
                'coldLeads',
                'userColdLeads',
                'dealCancel',
                'userDealCancel',
                'otherLeads',
                'userOtherLeads',
                'dealCancelPercentage',
                'userDealCancelPercentage',
                'otherLeadsPercentage',
                'userOtherLeadsPercentage',
                'hotPercentage',
                'userHotPercentage',
                'coldPercentage',
                'userColdPercentage',
                'chartData',
                'todayTotalTasks',
                'agedVehiclesCount'
            ));
        } catch (\Exception $e) {
            dd([
            'message'=>$e->getMessage(),
            'file'=>$e->getFile(),
            'line'=>$e->getLine()
            ]);
            Log::error('DashboardController@index error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while loading the dashboard.');
        }
    }

    /**
     * Format snake_case status into Title Case.
     * @param string $status
     * @return string
     */
    private function formatStatusLabel($status)
    {
        return ucwords(str_replace('_', ' ', $status));
    }
}
