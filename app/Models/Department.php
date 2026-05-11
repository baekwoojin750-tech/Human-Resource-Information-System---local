<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    // ── Relationships ─────────────────────────────────────────────────────

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function admins()
    {
        return $this->hasMany(Admin::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}