<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class FinancierController extends Controller
{
    /**
     * Financier Dashboard (Show funding status)
     */
    public function dashboard()
    {
        try {
            $user = Auth::user();

            // Fetch customers assigned to this financier (financier_id matches)
            $customers = User::role('customer')
                ->where('status', 'active')
                ->whereHas('metas', function($q) use ($user) {
                    $q->where('meta_key', 'financier_id')->where('meta_value', $user->id);
                })
                ->with('metas')
                ->orderBy('created_at', 'desc')
                ->get();

            return view('financier.dashboard', compact('customers'));
        } catch (\Exception $e) {
            Log::error('Error loading financier dashboard: ' . $e->getMessage());
            return back()->with('status', ['type' => 'danger', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Show the financier management page.
     */
    public function index()
    {
        try {
            // Fetch users with role 'financier' and are not 'inactive' (soft deleted equivalent)
            $financiers = User::role('financier')
                ->where('status', '!=', 'inactive')
                ->with('metas')
                ->orderBy('updated_at', 'desc')
                ->get();

            return view('financier.index', compact('financiers'));
        } catch (\Exception $e) {
            Log::error('Error loading financier management page: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show form to create a new financier.
     */
    public function create()
    {
        try {
            return view('financier.form');
        } catch (\Exception $e) {
            Log::error('Error loading financier create form: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Store a newly created financier with metas.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'   => 'required|string|max:255',
                'email'  => 'nullable|email|unique:users,email',
                'mobile' => 'nullable|string|max:20',
                'bank_manager_name'  => 'required|string|max:255',
                'bank_manager_phone' => 'required|string|max:20',
                'bank_manager_email' => 'nullable|email',
            ]);

            // Create User
            $user = User::create([
                'uid' => (string) Str::ulid(),
                'name'       => $request->name,
                // If email is empty, generate a dummy one as User needs email usually, or make it nullable in User model if supported?
                // Assuming User model requires email based on standard Laravel auth.
                // We'll generate a placeholder if empty.
                'email'      => $request->email ?? (Str::slug($request->name) . '_' . Str::random(5) . '@placeholder.com'),
                'password'   => Hash::make('password'), // Default password
                'status'     => 'active',
            ]);

            $user->assignRole('financier');

            // Save Metas
            if(!empty($validated['mobile'])) {
                $user->setMeta('phone', $validated['mobile']);
            }

            if(!empty($validated['bank_manager_name'])) {
                $user->setMeta('bank_manager_name', $validated['bank_manager_name']);
            }

            if(!empty($validated['bank_manager_phone'])) {
                $user->setMeta('bank_manager_phone', $validated['bank_manager_phone']);
            }

            if(!empty($validated['bank_manager_email'])) {
                $user->setMeta('bank_manager_email', $validated['bank_manager_email']);
            }

            return redirect()->route('financier.index')->with('status', [
                'type' => 'success',
                'message' => 'Financier created successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating financier: ' . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show form to edit a financier.
     */
    public function edit($financierUid)
    {
        try {
            // Find User by uid
            $financier = User::where('uid', $financierUid)->with('metas')->firstOrFail();
            return view('financier.form', compact('financier'));
        } catch (\Exception $e) {
            Log::error("Error loading edit form for financier UID {$financierUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update an existing financier.
     */
    public function update(Request $request, $financierUid)
    {
        try {
            $financier = User::where('uid', $financierUid)->firstOrFail();

            $validated = $request->validate([
                'name'   => 'required|string|max:255',
                'email'  => ['nullable', 'email', Rule::unique('users')->ignore($financier->id)],
                'mobile' => 'nullable|string|max:20',
                'bank_manager_name'  => 'required|string|max:255',
                'bank_manager_phone' => 'required|string|max:20',
                'bank_manager_email' => 'nullable|email',
            ]);

            $financier->update([
                'name'       => $request->name,
                'email'      => $request->email ?? $financier->email, // Keep existing if not provided or handle clearing? 
                // User logic: if email cleared, we might need a placeholder or allow it.
                // For now assuming if provided it updates.
            ]);
            
            // Allow updating email to empty? If so we need that placeholder logic again or validation.
            // Let's stick to update if provided.

            // Update Metas
            $financier->setMeta('phone', $validated['mobile'] ?? '');
            
            if(!empty($validated['bank_manager_name'])) {
                $financier->setMeta('bank_manager_name', $validated['bank_manager_name']);
            }

            if(!empty($validated['bank_manager_phone'])) {
                $financier->setMeta('bank_manager_phone', $validated['bank_manager_phone']);
            }

            if(!empty($validated['bank_manager_email'])) {
                $financier->setMeta('bank_manager_email', $validated['bank_manager_email']);
            }

            return redirect()->route('financier.index')->with('status', [
                'type' => 'success',
                'message' => 'Financier updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error("Error updating financier UID {$financierUid}: " . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Mark a financier as deleted (soft delete via status column).
     */
    public function destroy($financierUid)
    {
        try {
            $financier = User::where('uid', $financierUid)->first();

            if (!$financier) {
                return response()->json([
                    'success' => false,
                    'message' => 'Financier not found'
                ], 404);
            }

            $financier->update(['status' => 'inactive']); // Soft delete logic for User

            return redirect()->route('financier.index')->with('status', [
                'type' => 'success',
                'message' => 'Financier deleted successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error("Error deleting financier UID {$financierUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }
}
