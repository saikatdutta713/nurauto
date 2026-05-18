<?php

namespace App\Http\Controllers\Auth;

use App\Constants\EntityStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Throwable;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

class RegisteredUserController extends Controller
{
    // Constants for important configuration
    const DEFAULT_ROLE = 'customer';
    const GUARD_NAME = 'web';

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        Log::info('Registration view accessed');
        return view('auth.register');
    }

    /**
     * Create a new user.
     * @param array $user_data
     * @param bool $notify
     * @param bool $passwordless
     * @param string|null $role
     * @return User|RedirectResponse
     */
    public static function create_user($user_data, $notify = true, $passwordless = false, $role = null): User|RedirectResponse
    {
        Log::info('Starting user creation process', ['email' => $user_data['email'] ?? 'unknown']);

        $err_messages = [
            'name.required' => 'Name is required',
            'name.string' => 'Name must be a string',
            'name.max' => 'Name must be less than 255 characters',
            'email.required' => 'Email is required',
            'email.string' => 'Email must be a string',
            'email.lowercase' => 'Email must be lowercase',
            'email.email' => 'Email must be a valid email',
            'email.max' => 'Email must be less than 255 characters',
            'email.unique' => 'Email already exists',
        ];
        $err_messages['password.min']        = 'Password must be at least 8 characters.';
        $err_messages['password.letters']    = 'Password must contain at least one letter.';
        $err_messages['password.mixed']      = 'Password must include both uppercase and lowercase letters.';
        $err_messages['password.numbers']    = 'Password must include at least one number.';
        $err_messages['password.symbols']    = 'Password must include at least one special character.';

        $validation_expression = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
        ];

        if ($passwordless == false) {
            $err_messages['password.required'] = 'Password is required';
            $err_messages['password.confirmed'] = 'Password confirmation is required';
            $validation_expression['password'] = ['required', 'confirmed',
                Password::min(8)               // Minimum 8 characters
                    ->letters()                // Must contain at least one letter
                    ->mixedCase()              // Must contain uppercase & lowercase
                    ->numbers()                // Must contain at least one number
                    ->symbols()                // Must contain at least one symbol
            ];
        }

        try {
            $validator = Validator::make($user_data, $validation_expression, $err_messages);
            if ($validator->fails()) {
                Log::warning('User creation validation failed', ['errors' => $validator->errors()->all()]);
                return redirect()->back()->withErrors($validator->errors())->withInput();
            }

            // Prepare the data for user creation with all required fields
            $userDataForCreation = [
                'uid' => Str::ulid()->toString(),
                'status' => EntityStatus::ACTIVE,
                'name' => $user_data['name'],
                'email' => $user_data['email'],
            ];

            if ($passwordless == false) {
                $userDataForCreation['password'] = Hash::make($user_data["password"]);
            } else {
                $userDataForCreation['password'] = null;
            }

            Log::debug('User data prepared for creation', array_merge($userDataForCreation, ['password' => '***']));

            // Create user
            $user = User::create($userDataForCreation);
            Log::info('User created successfully', ['user_id' => $user->id, 'uid' => $user->uid]);

            // Assign role
            try {
                $roleName = $role ?? self::DEFAULT_ROLE;
                Log::debug('Attempting to assign role', ['role' => $roleName, 'guard' => self::GUARD_NAME]);

                $customerRole = Role::firstOrCreate(
                    ['name' => $roleName, 'guard_name' => self::GUARD_NAME]
                );

                $user->assignRole($customerRole);
                Log::info('Role assigned successfully', ['user_id' => $user->id, 'role' => $roleName]);
            } catch (Throwable $roleError) {
                Log::error('Role assignment failed', [
                    'user_id' => $user->id,
                    'error' => $roleError->getMessage(),
                    'trace' => $roleError->getTraceAsString()
                ]);

                // Continue without role assignment - user is created but without role
                // You might want to handle this differently based on your requirements
            }

            // Send notification if requested
            if ($notify == true) {
                try {
                    event(new Registered($user));
                    Log::info('Registration event fired', ['user_id' => $user->id]);
                } catch (Throwable $eventError) {
                    Log::error('Registration event failed', [
                        'user_id' => $user->id,
                        'error' => $eventError->getMessage()
                    ]);
                    // Continue even if event fails
                }
            }

            Log::info('User creation completed successfully', ['user_id' => $user->id]);
            return $user;
        } catch (Throwable $e) {
            Log::error('User creation process failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_data' => array_merge($user_data, ['password' => '***'])
            ]);

            // Return error response
            return redirect()->back()
                ->withErrors(['general' => 'An error occurred during registration. Please try again.'])
                ->withInput();
        }
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        Log::info('Registration request received', ['email' => $request->email]);

        try {
            $user = self::create_user($request->all(), true, false, self::DEFAULT_ROLE);

            
            if ($user instanceof RedirectResponse) {
                Log::warning('Registration returned redirect response (likely validation error)');
                return $user;
            }
            
            // Send welcome email
            Mail::to($user->email)->send(new WelcomeMail($user));
            
            // Attempt to log in the user
            try {
                Auth::login($user);
                Log::info('User logged in successfully after registration', ['user_id' => $user->id]);
                
                

                return redirect(route('dashboard', absolute: false))
                    ->with('success', 'Registration successful!');
            } catch (Throwable $loginError) {
                Log::error('Auto-login failed after registration', [
                    'user_id' => $user->id,
                    'error' => $loginError->getMessage()
                ]);

                return redirect(route('login'))
                    ->with('success', 'Registration successful! Please log in.')
                    ->with('error', 'Automatic login failed. Please log in manually.');
            }
        } catch (Throwable $e) {
            Log::critical('Unexpected error during registration process', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withErrors(['general' => 'A system error occurred. Please try again later.'])
                ->withInput();
        }
    }
}