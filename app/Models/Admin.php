<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';
    public $timestamps = false;
    protected $fillable = ['nama', 'username', 'password'];
    protected $hidden = ['password'];
    protected $rememberTokenName = '';

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
