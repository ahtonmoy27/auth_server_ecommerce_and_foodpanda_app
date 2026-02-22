<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SsoClient;
use App\Services\JwtService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SsoController extends Controller
{
    protected JwtService $jwtService;

    public function __construct(JwtService $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    /**
     * SSO Authorization endpoint.
     * Client apps redirect here to initiate SSO.
     */
    public function authorize(Request $request)
    {
        $clientId = $request->get('client_id');
        $redirectUri = $request->get('redirect_uri');
        $state = $request->get('state'); // CSRF protection

        // Validate client
        $clients = config('sso.clients');
        if (!isset($clients[$clientId])) {
            return response()->json(['error' => 'Invalid client_id'], 400);
        }

        // Store SSO request data in session
        session([
            'sso_client_id' => $clientId,
            'sso_redirect_uri' => $redirectUri ?? $clients[$clientId]['redirect_uri'],
            'sso_state' => $state,
        ]);

        // If user is already authenticated, generate token and redirect
        if (Auth::check()) {
            return $this->generateTokenAndRedirect(Auth::user(), $clientId, $redirectUri, $state);
        }

        // Show login form
        return redirect()->route('sso.login.form');
    }

    /**
     * Show login form.
     */
    public function showLoginForm()
    {
        // Check if this is an SSO request
        $clientId = session('sso_client_id');
        $clients = config('sso.clients');
        
        $clientName = $clientId && isset($clients[$clientId]) 
            ? $clients[$clientId]['name'] 
            : null;

        return view('auth.login', [
            'clientName' => $clientName,
            'isSso' => !empty($clientId),
        ]);
    }

    /**
     * Handle login form submission.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Check if this is an SSO request
            $clientId = session('sso_client_id');
            if ($clientId) {
                $redirectUri = session('sso_redirect_uri');
                $state = session('sso_state');

                // Clear SSO session data
                session()->forget(['sso_client_id', 'sso_redirect_uri', 'sso_state']);

                return $this->generateTokenAndRedirect(Auth::user(), $clientId, $redirectUri, $state);
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    /**
     * Handle registration.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        // Check if this is an SSO request
        $clientId = session('sso_client_id');
        if ($clientId) {
            $redirectUri = session('sso_redirect_uri');
            $state = session('sso_state');

            // Clear SSO session data
            session()->forget(['sso_client_id', 'sso_redirect_uri', 'sso_state']);

            return $this->generateTokenAndRedirect($user, $clientId, $redirectUri, $state);
        }

        return redirect()->route('dashboard');
    }

    /**
     * Show registration form.
     */
    public function showRegisterForm()
    {
        $clientId = session('sso_client_id');
        $clients = config('sso.clients');
        
        $clientName = $clientId && isset($clients[$clientId]) 
            ? $clients[$clientId]['name'] 
            : null;

        return view('auth.register', [
            'clientName' => $clientName,
            'isSso' => !empty($clientId),
        ]);
    }

    /**
     * Validate SSO token (API endpoint for client apps).
     */
    public function validateToken(Request $request)
    {
        $token = $request->input('token');
        
        if (!$token) {
            return response()->json(['error' => 'Token required'], 400);
        }

        $data = $this->jwtService->validateToken($token);

        if (!$data) {
            return response()->json(['error' => 'Invalid or expired token'], 401);
        }

        return response()->json([
            'valid' => true,
            'user' => $data['user'],
        ]);
    }

    /**
     * Logout from all systems.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to referer or home
        $redirectTo = $request->get('redirect');
        if ($redirectTo) {
            return redirect($redirectTo);
        }

        return redirect()->route('home');
    }

    /**
     * Generate JWT token and redirect to client app.
     */
    protected function generateTokenAndRedirect(User $user, string $clientId, ?string $redirectUri, ?string $state)
    {
        $clients = config('sso.clients');
        $redirectUri = $redirectUri ?? $clients[$clientId]['redirect_uri'];

        // Generate JWT token
        $token = $this->jwtService->generateToken($user, $clientId);

        // Build redirect URL with token
        $params = ['token' => $token];
        if ($state) {
            $params['state'] = $state;
        }

        $redirectUrl = $redirectUri . '?' . http_build_query($params);

        return redirect()->away($redirectUrl);
    }

    /**
     * Dashboard for authenticated users.
     */
    public function dashboard()
    {
        $clients = config('sso.clients');
        return view('dashboard', [
            'user' => Auth::user(),
            'clients' => $clients,
        ]);
    }

    /**
     * Home page.
     */
    public function home()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('home');
    }
}
