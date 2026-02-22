<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\User;
use App\Models\SsoToken;
use Illuminate\Support\Str;

class JwtService
{
    private string $secretKey;
    private string $algorithm = 'HS256';
    private int $tokenExpiry = 300; // 5 minutes

    public function __construct()
    {
        $this->secretKey = config('sso.jwt_secret', env('SSO_JWT_SECRET', 'your-secret-key-change-this'));
    }

    /**
     * Generate a JWT token for SSO.
     */
    public function generateToken(User $user, string $clientApp): string
    {
        $issuedAt = time();
        $expiresAt = $issuedAt + $this->tokenExpiry;

        $payload = [
            'iss' => config('app.url'),
            'iat' => $issuedAt,
            'exp' => $expiresAt,
            'sub' => $user->id,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'client' => $clientApp,
            'jti' => Str::uuid()->toString(), // Unique token ID
        ];

        $token = JWT::encode($payload, $this->secretKey, $this->algorithm);

        // Store token in database for validation
        SsoToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'client_app' => $clientApp,
            'expires_at' => now()->addSeconds($this->tokenExpiry),
            'ip_address' => request()->ip(),
        ]);

        return $token;
    }

    /**
     * Validate and decode a JWT token.
     */
    public function validateToken(string $token): ?array
    {
        try {
            // Check if token exists and is not used
            $ssoToken = SsoToken::where('token', $token)
                               ->whereNull('used_at')
                               ->where('expires_at', '>', now())
                               ->first();

            if (!$ssoToken) {
                return null;
            }

            // Decode the JWT
            $decoded = JWT::decode($token, new Key($this->secretKey, $this->algorithm));

            // Mark token as used (single use)
            $ssoToken->markAsUsed();

            return [
                'user_id' => $decoded->sub,
                'user' => (array) $decoded->user,
                'client' => $decoded->client,
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get secret key for client apps (for signature verification only).
     */
    public function getSecretKey(): string
    {
        return $this->secretKey;
    }
}
