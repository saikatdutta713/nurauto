<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class DealerController extends Controller
{
    public function index()
    {
        try {
            $dealers = Dealer::where('status', 'active')->orderBy('created_at', 'desc')->get();
            return view('dealer.index', compact('dealers'));
        } catch (\Exception $e) {
            Log::error('Error fetching dealers: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => 'Error fetching dealers']);
        }
    }

    public function create()
    {
        return view('dealer.form');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:255',
            ]);

            $dealer = Dealer::create([
                'uid' => (string) Str::ulid(),
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'created_by' => auth()->id() ?? 0,
                'updated_by' => auth()->id() ?? 0,
            ]);

            return redirect()->route('dealer.index')->with('status', ['type' => 'success', 'message' => 'Dealer created successfully']);
        } catch (\Exception $e) {
            Log::error('Error creating dealer: ' . $e->getMessage());
            return back()->withInput()->with('status', ['type' => 'danger', 'message' => 'Error creating dealer']);
        }
    }

    public function edit($uid)
    {
        try {
            $dealer = Dealer::where('uid', $uid)->firstOrFail();
            return view('dealer.form', compact('dealer'));
        } catch (\Exception $e) {
            return back()->with('status', ['type' => 'danger', 'message' => 'Dealer not found']);
        }
    }

    public function update(Request $request, $uid)
    {
        try {
            $dealer = Dealer::where('uid', $uid)->firstOrFail();
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:255',
            ]);

            $dealer->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'updated_by' => auth()->id() ?? 0,
            ]);

            return redirect()->route('dealer.index')->with('status', ['type' => 'success', 'message' => 'Dealer updated successfully']);
        } catch (\Exception $e) {
            Log::error('Error updating dealer: ' . $e->getMessage());
            return back()->withInput()->with('status', ['type' => 'danger', 'message' => 'Error updating dealer']);
        }
    }

    public function destroy($uid)
    {
        try {
            $dealer = Dealer::where('uid', $uid)->firstOrFail();
            $dealer->update(['status' => 'deleted']);
            return redirect()->route('dealer.index')->with('status', ['type' => 'success', 'message' => 'Dealer deleted successfully']);
        } catch (\Exception $e) {
            return back()->with('status', ['type' => 'danger', 'message' => 'Error deleting dealer']);
        }
    }
}
