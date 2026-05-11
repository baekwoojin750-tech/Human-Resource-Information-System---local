<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningDevelopment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_type',
        'title_of_learning_development',
        'type',
        'conducted_sponsored_by',
        'date_from',
        'date_to',
        'number_of_hours',
        'division_province',
    ];

    protected $casts = [
        'date_from' => 'date',
        'date_to'   => 'date',
    ];

    /**
     * The user (Employee or Admin) that owns this record.
     */
    public function employee()
    {
        if ($this->user_type === 'admin') {
            return $this->belongsTo(\App\Models\Admin::class, 'user_id');
        }
        return $this->belongsTo(Employee::class, 'user_id');
    }

    /**
     * Unified accessor: returns the owning model regardless of user_type.
     */
    public function getOwnerAttribute()
    {
        if ($this->user_type === 'admin') {
            return \App\Models\Admin::find($this->user_id);
        }
        return Employee::find($this->user_id);
    }

    /**
     * Scope: filter by keyword (title or sponsor).
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title_of_learning_development', 'like', "%{$search}%")
              ->orWhere('conducted_sponsored_by', 'like', "%{$search}%");
        });
    }
}