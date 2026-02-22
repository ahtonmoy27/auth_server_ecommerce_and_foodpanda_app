<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SsoClient extends Model
{
    protected $fillable = [
        'name',
        'client_id',
        'client_secret',
        'redirect_uri',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Find a client by client_id.
     */
    public static function findByClientId(string $clientId): ?self
    {
        return self::where('client_id', $clientId)
                   ->where('is_active', true)
                   ->first();
    }

    /**
     * Validate client credentials.
     */
    public function validateSecret(string $secret): bool
    {
        return $this->client_secret === $secret;
    }
}
