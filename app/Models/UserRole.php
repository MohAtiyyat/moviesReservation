<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Role;

class UserRole extends Model
{
    protected $fillable = [
        'user_id',
        'role_id',
    ];

    protected $table = 'user_role';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function roleName()
    {
        return $this->role?->name;
    }
}
