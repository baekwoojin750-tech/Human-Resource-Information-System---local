<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\LearningDevelopment;
use App\Models\ServiceRecord;

class Employee extends Authenticatable
{
    protected $table = 'employees';

    protected $fillable = [
        'name',
        'full_name',
        'gender',
        'phone_number',
        'allergy',
        'tshirt_size',
        'department',
        'department_id',
        'position',
        'contract_date',
        'salary_grade',
        'employment_status',
        'profile_image',
        'username',
        'password',
        'email',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'contract_date' => 'date',
    ];

    // ── Auth overrides ────────────────────────────────────────────────────────

    /**
     * Tell Laravel's auth system to use 'username' instead of 'email'
     * when identifying this model during login.
     */
    public function getAuthIdentifierName(): string
    {
        return 'id';
    }

    public function getAuthIdentifier(): mixed
    {
        return $this->id;
    }

    public function getAuthPassword(): string
    {
        return $this->password;
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function learningDevelopments()
    {
        return $this->hasMany(LearningDevelopment::class, 'user_id')
                    ->where('user_type', 'employee');
    }

    public function serviceRecords(): \Illuminate\Database\Eloquent\Relations\MorphMany
{
    return $this->morphMany(\App\Models\ServiceRecord::class, 'recordable');
}
}