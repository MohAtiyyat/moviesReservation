<?php

namespace App\Http\Traits;
use App\Models\PersonalAccessTokens;

trait UserRoleTrait
{
    public function hasRole($role)
    {
        $bearerToken = explode('|', request()->bearerToken()) ?? null;
        if (!$bearerToken || count($bearerToken) !== 2) {
            if($role === 'guest') {
                return true;
            }
            return false;
        }
        $token = PersonalAccessTokens::where('token', hash('sha256', $bearerToken[1]))
        ->where('tokenable_id', $bearerToken[0])
        ->where(function ($query) {
            $query->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        })
        ->first();

        return $token?->user?->role === $role;    
    }

    public function hasAnyRole($roles)
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }
        return false;
    }
    
}
