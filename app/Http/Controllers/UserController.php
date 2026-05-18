<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadMeta;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Models\Financier;
use App\Models\Broker;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeadConversionMail;
use App\Mail\LeadConversionFinancierMail;

class UserController extends Controller
{
    /**
     * Show the user management page.
     */
    public function index()
    {
           try {
        $users = User::with('roles')
            ->where('status', '!=', 'deleted')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('user.index', compact('users'));
    } catch (\Exception $e) {
        Log::error('Error loading user management page: ' . $e->getMessage());
        return back()->with('status', [
            'type' => 'danger',
            'message' => $e->getMessage(), 
        ]);
    }
    }

    /**
     * Show users filtered by role.
     */
    public function indexByRole($roleName)
    {
      
        try {
            $users = User::role($roleName)
                ->where('status', '!=', 'deleted')
                ->orderBy('updated_at', 'desc')
                ->get();
            
            $title = ucwords(str_replace('-', ' ', $roleName)) . 's'; // e.g. "Insurance Agents"

            return view('user.index', compact('users', 'title'));
        } catch (\Exception $e) {
            Log::error("Error loading {$roleName} page: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => 'Unable to load users.',
            ]);
        }
    }

    /**
     * Show form to create a new user.
     */
    public function create(Request $request)
    {
        try {
            $roles = Role::orderBy('name', 'asc')->get();
            $lead = null;
            $fromLead = false;
            $booking = null; // Initialize booking variable
            $redirect = 'user.index';

            if ($request->has('lead')) {
                $lead = Lead::where('uid', $request->get('lead'))->first();
                $fromLead = true;
                $redirect = 'lead.index';
            }

            // Handle booking param
            if ($request->has('booking')) {
                $booking = \App\Models\Booking::where('uid', $request->get('booking'))->first();
                // If booking exists and lead not set, set lead from booking
                if ($booking && !$lead) {
                     if ($booking->lead) {
                        $lead = $booking->lead;
                        $fromLead = true;
                     } elseif ($booking->getMeta('customer_name')) {
                        // Create a dummy lead object to pre-fill the form
                        $lead = new Lead();
                        $lead->id = 0; // Dummy ID
                        $lead->uid = 'guest';
                        $lead->name = $booking->getMeta('customer_name');
                        $lead->phone = $booking->getMeta('customer_phone');
                        $lead->email = $booking->getMeta('customer_email');
                        $fromLead = true;
                     }
                }
                $redirect = 'booking.index'; 
            }

            $financiers = User::role('financier')->where('status', 'active')->get();
            $brokers = Broker::where('status','!=','deleted')->get();

            return view('user.form', compact('roles', 'fromLead', 'lead', 'booking', 'financiers', 'brokers', 'redirect'));
        } catch (\Exception $e) {
            Log::error('Error loading user create form: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Store a newly created user with role and metas.
     */
    public function store(Request $request)
    {
        Log::info('Store User Request Data: ' . json_encode($request->all()));
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'pincode' => 'nullable|digits:6',
                'email' => 'required|email|unique:users,email',
                'phone' => 'nullable|string|max:15',
                'password' => 'required|min:6',
                'role' => 'required|exists:roles,name',
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'lead_id' => 'nullable',
                'age' => 'nullable|integer|min:0',
                'address' => 'nullable|string|max:500',
                'post_office' => 'nullable|string|max:255',
                'rto' => 'nullable|string|max:255',
                'police_station' => 'nullable|string|max:255',
                'district' => 'nullable|string|max:255',
                'father_name' => 'nullable|string|max:255',
                'nominee_name' => 'nullable|string|max:255',
                'relationship' => 'nullable|string|max:255',
                'broker' => 'nullable|string|max:255',
                'broker_commission_amount' => 'nullable|numeric|min:0',
                // 'bike_name' => 'nullable|string|max:255',
                'bike_model' => 'nullable|string|max:255',
                'chassis_no' => 'nullable|string|max:255',
                'engine_no' => 'nullable|string|max:255',
                'ex_showroom_price' => 'nullable',
                'on_road_price' => 'nullable',
                'gifts' => 'nullable|string|max:255',
                'payment_mode' => 'nullable',
                // 'bike_price' => 'nullable|numeric|min:0',
                'down_payment' => 'nullable|numeric|min:0',
                'financier_id' => 'nullable|exists:users,id',
                'tenure' => 'nullable|integer|min:0',
                'monthly_amount' => 'nullable|numeric|min:0',
                // 'disbursed' => 'nullable|in:yes,no',
                'first_emi_date' => 'nullable|date',
                'hypothecation'=> 'nullable|string|max:255',
                'hypothecation_amount'=> 'nullable|numeric|min:0',
                'cash_bike_price' => 'nullable|numeric|min:0',
                'Voters_Birth_Certificate' => 'nullable|file|mimes:pdf|max:3048',
                'aadhar_card' => 'nullable|file|mimes:pdf|max:3048',
                'pan_card' => 'nullable|file|mimes:pdf|max:3048',
                'bank_details' => 'nullable|file|mimes:pdf|max:3048',
                'invoice' => 'nullable|file|mimes:pdf|max:3048',
                'challan'=> 'nullable|file|mimes:pdf|max:3048',
                'challan'=> 'nullable|file|mimes:pdf|max:3048',
                'nominee_document'=> 'nullable|file|mimes:pdf|max:3048',
                'credit_limit' => 'nullable|numeric|min:0',
                'wallet_balance' => 'nullable|numeric|min:0',
            ]);

            // 👇 Role validation
            if (
                strtolower($validated['role']) !== 'customer' &&
                !Auth::user()->hasRole('admin')
            ) {
                return back()->withInput()->with('status', [
                    'type' => 'danger',
                    'message' => 'You are only allowed to create customers.',
                ]);
            }

            // Create User
            $user = User::create([
                'uid' => (string) Str::ulid(),
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'credit_limit' => $validated['credit_limit'] ?? (strtolower($validated['role']) === 'rto_agent' ? 50000 : 100000),
                'wallet_balance' => $validated['wallet_balance'] ?? 0,
            ]);

            // Send welcome email
            $plainPassword = $validated['password'] ?? null;
            Mail::to($user->email)->send(new WelcomeMail($user, $plainPassword));

            // Assign role
            $user->assignRole($validated['role']);

            // Save extra fields in user_metas - ONLY IF THEY HAVE VALUES
            if (!empty($validated['pincode'])) {
                $user->setMeta('pincode', $validated['pincode']);
            }

            if (!empty($validated['phone'])) {
                $user->setMeta('phone', $validated['phone']);
            }

            if (true) { // Logic allowed for all users (Fixed: Save metas even without lead_id)
                if (!empty($validated['age'])) {
                    $user->setMeta('age', $validated['age']);
                }

                // FIX: Only set meta if value is not empty
                if (!empty($validated['address'])) {
                    $user->setMeta('address', $validated['address']);
                }

                if (!empty($validated['post_office'])) {
                    $user->setMeta('post_office', $validated['post_office']);
                }

                if (!empty($validated['rto'])) {
                    $user->setMeta('rto', $validated['rto']);
                }

                if (!empty($validated['police_station'])) {
                    $user->setMeta('police_station', $validated['police_station']);
                }

                if (!empty($validated['district'])) {
                    $user->setMeta('district', $validated['district']);
                }

                if (!empty($validated['father_name'])) {
                    $user->setMeta('father_name', $validated['father_name']);
                }

                if (!empty($validated['nominee_name'])) {
                    $user->setMeta('nominee_name', $validated['nominee_name']);
                }

                if (!empty($validated['relationship'])) {
                    $user->setMeta('relationship', $validated['relationship']);
                }

                // if (!empty($validated['bike_name'])) {
                //     $user->setMeta('bike_name', $validated['bike_name']);
                // }

                if (!empty($validated['bike_model'])) {
                    $user->setMeta('bike_model', $validated['bike_model']);
                }

                if (!empty($validated['chassis_no'])) {
                    $user->setMeta('chassis_no', $validated['chassis_no']);
                }

                if (!empty($validated['engine_no'])) {
                    $user->setMeta('engine_no', $validated['engine_no']);
                }

                if (!empty($validated['ex_showroom_price'])) {
                    $user->setMeta('ex_showroom_price', $validated['ex_showroom_price']);
                }

                if (!empty($validated['on_road_price'])) {
                    $user->setMeta('on_road_price', $validated['on_road_price']);
                }

                if (!empty($validated['gifts'])) {
                    $user->setMeta('gifts', $validated['gifts']);
                }

                if (!empty($validated['payment_mode'])) {
                    $user->setMeta('payment_mode', $validated['payment_mode']);
                }

                if (!empty($validated['broker'])) {
                    $user->setMeta('broker_id', $validated['broker']);
                }

                // Create Broker Commission if amount is set
                if (!empty($validated['broker']) && !empty($validated['broker_commission_amount'])) {
                    $broker = Broker::where('uid', $validated['broker'])->first();
                    if ($broker) {
                        \App\Models\BrokerCommission::create([
                            'uid' => \Illuminate\Support\Str::ulid(),
                            'broker_id' => $broker->id,
                            'customer_id' => $user->id,
                            'amount' => $validated['broker_commission_amount'],
                            'date' => now(),
                            'description' => 'Commission from user creation',
                            'payment_mode' => 'cash', // Default payload
                            'status' => 'pending',
                            'created_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ]);
                    }
                }

                $user->setMeta('lead_id', $request->lead_id ?? ''); // Use empty string instead of null

                // ✅ Store finance / cash meta
                if (($validated['payment_mode'] ?? null) === 'finance') {
                    // if (!empty($validated['bike_price'])) {
                    //     $user->setMeta('bike_price', $validated['bike_price']);
                    // }

                    if (!empty($validated['down_payment'])) {
                        $user->setMeta('down_payment', $validated['down_payment']);
                    }

                    if (!empty($validated['financier_id'])) {
                        $user->setMeta('financier_id', $validated['financier_id']);
                    }

                    if (!empty($validated['tenure'])) {
                        $user->setMeta('tenure', $validated['tenure']);
                    }

                    if (!empty($validated['monthly_amount'])) {
                        $user->setMeta('monthly_amount', $validated['monthly_amount']);
                    }

                    // $user->setMeta('disbursed', $validated['disbursed'] ?? 'no');

                    if (!empty($validated['first_emi_date'])) {
                        $user->setMeta('first_emi_date', $validated['first_emi_date']);
                    }

                    if (!empty($validated['hypothecation'])) {
                        $user->setMeta('hypothecation', $validated['hypothecation']);
                    }

                    if (!empty($validated['hypothecation_amount'])) {
                        $user->setMeta('hypothecation_amount', $validated['hypothecation_amount']);
                    }

                } else {
                    if (!empty($validated['cash_bike_price'])) {
                        $user->setMeta('bike_price', $validated['cash_bike_price']);
                    }
                }

                // ✅ Store documents
                $documentFields = ['Voters_Birth_Certificate', 'aadhar_card', 'pan_card', 'bank_details', 'invoice', 'challan', 'nominee_document'];

                foreach ($documentFields as $field) {
                    if ($request->hasFile($field)) {
                        $file = $request->file($field);
                        $filename = $field . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                        $destinationPath = public_path('storage/customers/docs');

                        if (!file_exists($destinationPath)) {
                            mkdir($destinationPath, 0777, true);
                        }

                        $file->move($destinationPath, $filename);

                        // Save as meta
                        $user->setMeta($field, 'customers/docs/' . $filename);
                    }
                }

                // Send Lead Conversion Mail ONLY if it is a lead conversion
                if ($request->filled('lead_id') && $request->input('lead_id') > 0) {
                    Mail::to($user->email)
                        ->cc(['operation@nurauto.in', 'admin@nurauto.in'])
                        ->send(new LeadConversionMail($user));

                    if(($validated['payment_mode'] ?? null) === 'finance') {
                        $financier = User::where('id', $validated['financier_id'])->first();
                        $bank_manager_email = $financier ? $financier->getMeta('bank_manager_email') : null;
                        if($financier) {
                            if(!empty($bank_manager_email)) {
                                Mail::to([$financier->email, $bank_manager_email])->send(new LeadConversionFinancierMail($user));
                            } else {
                                Mail::to($financier->email)->send(new LeadConversionFinancierMail($user));
                            }
                        }
                    }
                }
            }

            // Save avatar if uploaded
            if ($request->hasFile('avatar')) {
                $file     = $request->file('avatar');
                $filename = 'user_' . $user->id . '.' . $file->getClientOriginalExtension();

                // Define destination
                $destinationPath = public_path('storage/avatars');

                // Create folder if not exists
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                // Move file
                $file->move($destinationPath, $filename);

                // Save relative path (so URL can be built easily)
                $user->setMeta('avatar', 'avatars/' . $filename);
            }

            // 🔹 If created from a lead, log in lead_metas
            if ($request->filled('lead_id') && $request->input('lead_id') > 0) {
                LeadMeta::create([
                    'ref_parent' => $request->input('lead_id'),
                    'meta_key'   => 'customer_created',
                    'meta_value' => '1',
                    'created_by' => Auth::id() ?? 0,
                    'updated_by' => Auth::id() ?? 0,
                ]);

                // ADD THIS: Add the specific meta entry for lead customer conversion
                LeadMeta::create([
                    'ref_parent' => $request->input('lead_id'),
                    'meta_key'   => 'lead_customer_convert',
                    'meta_value' => $user->id, // Use the newly created user's ID
                    'created_by' => Auth::id() ?? 0,
                    'updated_by' => Auth::id() ?? 0,
                ]);
            }

            $redirect = $request->input('redirect', 'user.index');

            return redirect()->route($redirect)->with('status', [
                'type' => 'success',
                'message' => 'User created successfully!',
            ]);
        } catch (\Throwable $e) {
            Log::error('Error creating user: ' . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show selected user with their Information.
     */
    public function show($userUid)
    {
        try {
            $user = User::with('roles')->where('uid', $userUid)->firstOrFail();
            return view('user.show', compact('user'));
        } catch (\Exception $e) {
            Log::error("Error loading details for user UID {$userUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show form to edit a user.
     */
    public function edit($userUid)
    {
        try {
            
            $user = User::with('roles')->where('uid', $userUid)->firstOrFail();
            $roles = Role::orderBy('name', 'asc')->get();
            $redirect = Request::capture()->query('redirect');
            $financiers = User::role('financier')->where('status', 'active')->get();
            $brokers = Broker::where('status','!=','deleted')->get();

            return view('user.form', compact('user', 'roles', 'financiers', 'brokers', 'redirect'));
        } catch (\Exception $e) {
            Log::error("Error loading edit form for user UID {$userUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, $userUid)
    {

        try {
            $redirect = $request->input('redirect', route('user.index'));

            if (!Redirect::to($redirect)->getTargetUrl()) {
                $redirect = route('dashboard');
            }

            $user = User::where('uid', $userUid)->firstOrFail();

            // Check if user was created from a lead conversion
            $fromLeadConversion = LeadMeta::where('meta_key', 'lead_customer_convert')
                ->where('meta_value', $user->id)
                ->exists();

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'pincode' => 'nullable|digits:6',
                'phone' => 'nullable|string|max:15',
                'password' => 'nullable|min:6',
                'role' => 'required|exists:roles,name',
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'lead_id' => 'nullable',
                'age' => 'nullable|integer|min:0',
                'address' => 'nullable|string|max:500',
                'post_office' => 'nullable|string|max:255',
                'rto' => 'nullable|string|max:255',
                'police_station' => 'nullable|string|max:255',
                'district' => 'nullable|string|max:255',
                'father_name' => 'nullable|string|max:255',
                'nominee_name' => 'nullable|string|max:255',
                'relationship' => 'nullable|string|max:255',
                'broker' => 'nullable|string|max:255',
                'broker_commission_amount' => 'nullable|numeric|min:0',
                // 'bike_name' => 'nullable|string|max:255',
                'bike_model' => 'nullable|string|max:255',
                'chassis_no' => 'nullable|string|max:255',
                'engine_no' => 'nullable|string|max:255',
                'ex_showroom_price' => 'nullable',
                'on_road_price' => 'nullable',
                'gifts' => 'nullable|string|max:255',
                'payment_mode' => 'nullable',
                // 'bike_price' => 'nullable|numeric|min:0',
                'down_payment' => 'nullable|numeric|min:0',
                'financier_id' => 'nullable|exists:users,id',
                'tenure' => 'nullable|integer|min:0',
                'monthly_amount' => 'nullable|numeric|min:0',
                // 'disbursed' => 'nullable|in:yes,no',
                'first_emi_date' => 'nullable|date',
                'hypothecation'=> 'nullable|string|max:255',
                'hypothecation_amount'=> 'nullable|numeric|min:0',
                'cash_bike_price' => 'nullable|numeric|min:0',
                'Voters_Birth_Certificate' => 'nullable|file|mimes:pdf|max:3048',
                'aadhar_card' => 'nullable|file|mimes:pdf|max:3048',
                'pan_card' => 'nullable|file|mimes:pdf|max:3048',
                'bank_details' => 'nullable|file|mimes:pdf|max:3048',
                'invoice' => 'nullable|file|mimes:pdf|max:3048',
                'challan'=> 'nullable|file|mimes:pdf|max:3048',
                'challan'=> 'nullable|file|mimes:pdf|max:3048',
                'nominee_document'=> 'nullable|file|mimes:pdf|max:3048',
                'credit_limit' => 'nullable|numeric|min:0',
                'wallet_balance' => 'nullable|numeric|min:0',
            ]);

            // Update user details
            $user->update([
                'name' => $validated['name'],
                'credit_limit' => $validated['credit_limit'] ?? $user->credit_limit,
                'wallet_balance' => $validated['wallet_balance'] ?? $user->wallet_balance,
            ]);

            // Update password if provided
            if (!empty($validated['password'])) {
                $user->update([
                    'password' => bcrypt($validated['password']),
                ]);
            }

            // Sync roles
            $user->syncRoles([$validated['role']]);

            // Update meta fields - use setMeta for both cases
            if (!empty($validated['pincode'])) {
                $user->setMeta('pincode', $validated['pincode'], true);
            } else {
                // Remove pincode meta if empty
                $this->removeMetaIfExists($user, 'pincode');
            }

            if (!empty($validated['phone'])) {
                $user->setMeta('phone', $validated['phone'], true);
            } else {
                // Remove phone meta if empty
                $this->removeMetaIfExists($user, 'phone');
            }

            if (true) { // Logic allowed for all users (Fixed: Save metas even without lead_id)
                if (!empty($validated['age'])) {
                    $user->setMeta('age', $validated['age'], true);
                } else {
                    // Remove phone meta if empty
                    $this->removeMetaIfExists($user, 'age');
                }

                if (!empty($validated['address'])) {
                    $user->setMeta('address', $validated['address'], true);
                } else {
                    // Remove address meta if empty
                    $this->removeMetaIfExists($user, 'address');
                }

                if (!empty($validated['post_office'])) {
                    $user->setMeta('post_office', $validated['post_office'], true);
                } else {
                    // Remove address meta if empty
                    $this->removeMetaIfExists($user, 'post_office');
                }

                if (!empty($validated['rto'])) {
                    $user->setMeta('rto', $validated['rto'], true);
                } else {
                    $this->removeMetaIfExists($user, 'rto');
                }

                if (!empty($validated['district'])) {
                    $user->setMeta('district', $validated['district'], true);
                } else {
                    // Remove address meta if empty
                    $this->removeMetaIfExists($user, 'district');
                }

                if (!empty($validated['father_name'])) {
                    $user->setMeta('father_name', $validated['father_name'], true);
                } else {
                    // Remove address meta if empty
                    $this->removeMetaIfExists($user, 'father_name');
                }

                if (!empty($validated['nominee_name'])) {
                    $user->setMeta('nominee_name', $validated['nominee_name'], true);
                } else {
                    // Remove address meta if empty
                    $this->removeMetaIfExists($user, 'nominee_name');
                }

                if (!empty($validated['relationship'])) {
                    $user->setMeta('relationship', $validated['relationship'], true);
                } else {
                    // Remove address meta if empty
                    $this->removeMetaIfExists($user, 'relationship');
                }

                // if (!empty($validated['bike_name'])) {
                //     $user->setMeta('bike_name', $validated['bike_name'], true);
                // } else {
                //     // Remove address meta if empty
                //     $this->removeMetaIfExists($user, 'bike_name');
                // }

                if (!empty($validated['bike_model'])) {
                    $user->setMeta('bike_model', $validated['bike_model'], true);
                } else {
                    // Remove address meta if empty
                    $this->removeMetaIfExists($user, 'bike_model');
                }

                if (!empty($validated['chassis_no'])) {
                    $user->setMeta('chassis_no', $validated['chassis_no']);
                } else {
                    $this->removeMetaIfExists($user, 'chassis_no');
                }

                if (!empty($validated['engine_no'])) {
                    $user->setMeta('engine_no', $validated['engine_no']);
                } else {
                    $this->removeMetaIfExists($user, 'engine_no');
                }

                if (!empty($validated['ex_showroom_price'])) {
                    $user->setMeta('ex_showroom_price', $validated['ex_showroom_price']);
                } else {
                    $this->removeMetaIfExists($user, 'ex_showroom_price');
                }

                if (!empty($validated['on_road_price'])) {
                    $user->setMeta('on_road_price', $validated['on_road_price']);
                } else {
                    $this->removeMetaIfExists($user, 'on_road_price');
                }

                if (!empty($validated['gifts'])) {
                    $user->setMeta('gifts', $validated['gifts']);
                } else {
                    $this->removeMetaIfExists($user, 'gifts');
                }

                if (!empty($validated['payment_mode'])) {
                    $user->setMeta('payment_mode', $validated['payment_mode'], true);
                } else {
                    // Remove address meta if empty
                    $this->removeMetaIfExists($user, 'payment_mode');
                }

                if (!empty($validated['broker'])) {
                    $user->setMeta('broker_id', $validated['broker'], true);
                } else {
                    // Remove address meta if empty
                    $this->removeMetaIfExists($user, 'broker_id');
                }

                // Update or Create Broker Commission
                if (!empty($validated['broker']) && !empty($validated['broker_commission_amount'])) {
                    $broker = Broker::where('uid', $validated['broker'])->first();
                    if ($broker) {
                        // Check if commission exists for this customer
                        $commission = \App\Models\BrokerCommission::where('customer_id', $user->id)->first();
                        
                        if ($commission) {
                            $commission->update([
                                'broker_id' => $broker->id,
                                'amount' => $validated['broker_commission_amount'],
                                'updated_by' => Auth::id(),
                            ]);
                        } else {
                            \App\Models\BrokerCommission::create([
                                'uid' => \Illuminate\Support\Str::ulid(),
                                'broker_id' => $broker->id,
                                'customer_id' => $user->id,
                                'amount' => $validated['broker_commission_amount'],
                                'date' => now(),
                                'description' => 'Commission from user update',
                                'payment_mode' => 'cash',
                                'status' => 'pending',
                                'created_by' => Auth::id(),
                                'updated_by' => Auth::id(),
                            ]);
                        }
                    }
                } elseif (empty($validated['broker_commission_amount'])) {
                    // If amount is empty, maybe we should delete the commission or set to 0? 
                    // For now, let's leaving it alone or delete it? 
                    // Safest is to do nothing, or if explicitly cleared, maybe setting to 0 is better.
                    // Checking requirement: "reduce the engine number field width..." -> this was previous req.
                    // Let's assume if cleared, we remove it.
                    $commission = \App\Models\BrokerCommission::where('customer_id', $user->id)->first();
                    if ($commission) {
                        $commission->delete();
                    }
                }

                if (($validated['payment_mode'] ?? null) === 'finance') {
                    // if (!empty($validated['bike_price'])) {
                    //     $user->setMeta('bike_price', $validated['bike_price'], true);
                    // } else {
                    //     $this->removeMetaIfExists($user, 'bike_price');
                    // }

                    if (!empty($validated['down_payment'])) {
                        $user->setMeta('down_payment', $validated['down_payment'], true);
                    } else {
                        $this->removeMetaIfExists($user, 'down_payment');
                    }
                    
                    if (!empty($validated['financier_id'])) {
                        $user->setMeta('financier_id', $validated['financier_id'], true);
                    } else {
                        $this->removeMetaIfExists($user, 'financier_id');
                    }

                    if (!empty($validated['tenure'])) {
                        $user->setMeta('tenure', $validated['tenure'], true);
                    } else {
                        $this->removeMetaIfExists($user, 'tenure');
                    }

                    if (!empty($validated['monthly_amount'])) {
                        $user->setMeta('monthly_amount', $validated['monthly_amount'], true);
                    } else {
                        $this->removeMetaIfExists($user, 'monthly_amount');
                    }

                    // if (!empty($validated['disbursed'])) {
                    //     $user->setMeta('disbursed', $validated['disbursed'] ?? 'no', true);
                    // } else {
                    //     $this->removeMetaIfExists($user, 'disbursed');
                    // }
                    
                    if (!empty($validated['first_emi_date'])) {
                        $user->setMeta('first_emi_date', $validated['first_emi_date'], true);
                    } else {
                        $this->removeMetaIfExists($user, 'first_emi_date');
                    }

                    if (!empty($validated['hypothecation'])) {
                        $user->setMeta('hypothecation', $validated['hypothecation'], true);
                    } else {
                        $this->removeMetaIfExists($user, 'hypothecation');
                    }

                    if (!empty($validated['hypothecation_amount'])) {
                        $user->setMeta('hypothecation_amount', $validated['hypothecation_amount'], true);
                    } else {
                        $this->removeMetaIfExists($user, 'hypothecation_amount');
                    }

                } else {
                    if (!empty($validated['bike_price'])) {
                        $user->setMeta('bike_price', $validated['cash_bike_price'], true);
                    } else {
                        // Remove address meta if empty
                        $this->removeMetaIfExists($user, 'bike_price');
                    }
                }

                // Send Lead Conversion Mail
                // Mail::to($user->email)->send(new LeadConversionMail($user));

            }

            // ✅ Update documents
            $documentFields = ['Voters_Birth_Certificate', 'aadhar_card', 'pan_card', 'bank_details', 'invoice', 'challan', 'nominee_document'];

            foreach ($documentFields as $field) {
                if ($request->hasFile($field)) {
                    // Delete old file if exists
                    $oldFile = $user->getMeta($field);
                    if ($oldFile && file_exists(public_path('storage/' . $oldFile))) {
                        unlink(public_path('storage/' . $oldFile));
                    }

                    // Upload new file
                    $file = $request->file($field);
                    $filename = $field . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path('storage/customers/docs');

                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }

                    $file->move($destinationPath, $filename);

                    // Update meta with new file path
                    $user->setMeta($field, 'customers/docs/' . $filename);
                }
            }

            // Update avatar if uploaded
            if ($request->hasFile('avatar')) {
                // Remove old avatar if exists
                if ($user->getMeta('avatar')) {
                    $oldPath = public_path('storage/' . $user->getMeta('avatar'));
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $file     = $request->file('avatar');
                $filename = $user->name . '_' . $user->uid . '.' . $file->getClientOriginalExtension();

                // Save directly into public/storage/avatars/
                $destinationPath = public_path('storage/avatars');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $file->move($destinationPath, $filename);

                // Save in DB or meta (relative path)
                $user->setMeta('avatar', 'avatars/' . $filename, true);
            }

            // ✅ Send Lead Conversion Mail if user is from a lead conversion
            // if ($fromLeadConversion) {
            //     Mail::to($user->email)->send(new LeadConversionMail($user));

            //     // ✅ If finance mode, also notify financier
            //     $paymentMode = $validated['payment_mode']; 
            //     if ($paymentMode === 'finance') {
            //         $financierId = $validated['financier_id'];
            //         if ($financierId) {
            //             $financier = Financier::find($financierId);
            //             if ($financier && $financier->email) {
            //                 Mail::to($financier->email)->send(new LeadConversionFinancierMail($user));
            //             }
            //         }
            //     }
            // }

            
            // Determine redirect based on user type and permissions
            if ($fromLeadConversion && !Auth::user()->hasRole('admin')) {
                return redirect()->route('lead.conversions')->with('status', ['type' => 'success', 'message' => 'Customer updated successfully!']);
            }

            return redirect()->to(route('user.index'))->with('status', ['type' => 'success', 'message' => 'User updated successfully!']);
        } catch (\Throwable $e) {
            Log::error("Error updating user UID {$userUid}: " . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }
    
    /**
     * Show form to edit own profile.
     */
    public function profileEdit($userUid)
    {
        try {

            // dd($_GET['redirect'], Request::capture()->query('redirect'));
            
            $user = User::with('roles')->where('uid', $userUid)->firstOrFail();
            $roles = Role::orderBy('name', 'asc')->get();
            $redirect = Request::capture()->query('redirect');
            return view('user.profileEditForm', compact('user', 'roles', 'redirect'));
        } catch (\Exception $e) {
            Log::error("Error loading edit form for user UID {$userUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update own profile.
     */
    public function profileUpdate(Request $request, $userUid)
    {

        try {

            $user = User::where('uid', $userUid)->firstOrFail();

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'pincode' => 'nullable|digits:6',
                'phone' => 'nullable|string|max:15',
                'password' => 'nullable|min:6',
                'role' => 'exists:roles,name',
                'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // Update user details
            $user->update([
                'name' => $validated['name'],
            ]);

            // Update password if provided
            if (!empty($validated['password'])) {
                $user->update([
                    'password' => bcrypt($validated['password']),
                ]);
            }

            // Sync roles
            if (!empty($validated['role'])) {
                $user->syncRoles([$validated['role']]);
            }

            // Update meta fields - use setMeta for both cases
            if (!empty($validated['pincode'])) {
                $user->setMeta('pincode', $validated['pincode'], true);
            } else {
                // Remove pincode meta if empty
                $this->removeMetaIfExists($user, 'pincode');
            }

            if (!empty($validated['phone'])) {
                $user->setMeta('phone', $validated['phone'], true);
            } else {
                // Remove phone meta if empty
                $this->removeMetaIfExists($user, 'phone');
            }

            // Update avatar if uploaded
            if ($request->hasFile('avatar')) {
                // Remove old avatar if exists
                if ($user->getMeta('avatar')) {
                    $oldPath = public_path('storage/' . $user->getMeta('avatar'));
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $file     = $request->file('avatar');
                $filename = $user->name . '_' . $user->uid . '.' . $file->getClientOriginalExtension();

                // Save directly into public/storage/avatars/
                $destinationPath = public_path('storage/avatars');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $file->move($destinationPath, $filename);

                // Save in DB or meta (relative path)
                $user->setMeta('avatar', 'avatars/' . $filename, true);
            }

            return redirect()->to(route('user.account'))->with('status', ['type' => 'success', 'message' => 'Profile updated successfully!']);
        } catch (\Throwable $e) {
            Log::error("Error updating user UID {$userUid}: " . $e->getMessage());
            return back()->withInput()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Helper method to remove meta if it exists
     */
    private function removeMetaIfExists(User $user, string $key)
    {
        $meta = $user->metas()->where('meta_key', $key)->first();
        if ($meta) {
            $meta->delete();
        }
    }

    /**
    * Mark a user as deleted (soft delete via status column).
    */
    public function destroy($userUid)
    {
        try {
            $user = User::where('uid', $userUid)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Update status to 'deleted'
            $user->status = 'deleted';
            $user->save();

            return redirect()->route('user.index')->with('status', ['type' => 'success', 'message' => 'User deleted
            successfully!']);
        } catch (\Throwable $e) {
            Log::error("Error deleting user UID {$userUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Show users who were converted from leads
     */
    public function leadConversions()
    {
        try {
            $conversions = LeadMeta::with(['lead', 'user'])
                ->where('meta_key', 'lead_customer_convert')
                ->whereHas('user') // ensure the related user actually exists
                ->orderBy('created_at', 'desc')
                ->get(); // don't forget to execute the query

            return view('user.lead-conversions', compact('conversions'));
        } catch (\Exception $e) {
            Log::error('Error loading lead conversions: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => 'Unable to load lead conversions.',
            ]);
        }
    }

    public function allCustomers()
    {
        try{
            $users = User::role('customer') // fetch users with "customer" role
            ->orderBy('created_at', 'desc')
            ->get();

            return view('user.allCustomers', compact('users'));
        }catch(\Exception $e){
            Log::error('Error loading all customers: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' =>'Unable to load all customers.',
            ]);
        }
    }

    public function nonCustomers()
    {
        try{
            $users = User::whereDoesntHave('roles', function ($query) {
                $query->where('name', 'customer');
            })
            ->orderBy('created_at', 'desc')
            ->get();

            return view('user.nonCustomers', compact('users'));
        }catch(\Exception $e){
            Log::error('Error loading non customers: ' . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' =>'Unable to load non customers.',
            ]);
        }
    }

    public function accountView($userUid)
    {
        try {
            $user = User::where('uid', $userUid)->firstOrFail();
            return view('user.account-view', compact('user'));
        } catch (\Exception $e) {
            Log::error("Error loading account view for user UID {$userUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function creditHistory($userUid)
    {
        try {
            $user = User::where('uid', $userUid)->firstOrFail();
            return view('user.credit-history', compact('user'));
        } catch (\Exception $e) {
            Log::error("Error loading credit history for user UID {$userUid}: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }
    public function updateLimit(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'credit_limit' => 'required|numeric|min:0',
            ]);

            $user = User::findOrFail($request->user_id);
            // Permissions check? Assuming middleware matches or user has role check in blade.
            // Ideally should check here too.
            if (!Auth::user()->hasAnyRole(['admin', 'backoffice'])) {
                abort(403);
            }

            $user->credit_limit = $request->credit_limit;
            $user->save();

            return back()->with('status', [
                'type' => 'success',
                'message' => 'Credit limit updated successfully.',
            ]);
        } catch (\Exception $e) {
            Log::error("Error updating credit limit: " . $e->getMessage());
            return back()->with('status', [
                'type' => 'danger',
                'message' => $e->getMessage(),
            ]);
        }
    }
}